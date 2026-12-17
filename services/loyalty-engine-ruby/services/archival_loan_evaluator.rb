# frozen_string_literal: true

module Loyalty
  # Evaluates VIP patron and museum institution eligibility for archival runway garment loans
  class ArchivalLoanEvaluator
    ELIGIBLE_TIERS = {
      'ATELIER_ELITE' => { max_loan_days: 14, deposit_rate: 0.0, requires_curator_approval: false },
      'PLATINUM' => { max_loan_days: 7, deposit_rate: 0.25, requires_curator_approval: true },
      'MUSEUM_PARTNER' => { max_loan_days: 90, deposit_rate: 0.0, requires_curator_approval: true }
    }.freeze

    def evaluate_loan_request(tier:, appraised_value_eur:, requested_days:, climate_attested:)
      policy = ELIGIBLE_TIERS[tier]
      return denied_response('TIER_NOT_ELIGIBLE_FOR_ARCHIVE_LOAN') unless policy
      return denied_response('CLIMATE_PRESERVATION_ATTESTATION_REQUIRED') unless climate_attested

      if requested_days <= 0 || requested_days > policy[:max_loan_days]
        return denied_response("LOAN_DURATION_EXCEEDS_MAX_#{policy[:max_loan_days]}_DAYS")
      end

      security_deposit_eur = (appraised_value_eur * policy[:deposit_rate]).round(2)

      {
        approved: true,
        reason: 'APPROVED',
        max_loan_days: policy[:max_loan_days],
        security_deposit_eur: security_deposit_eur,
        curator_signoff_required: policy[:requires_curator_approval],
        insured_transit_mandatory: appraised_value_eur >= 25_000
      }
    end

    private

    def denied_response(reason)
      {
        approved: false,
        reason: reason,
        max_loan_days: 0,
        security_deposit_eur: 0.0,
        curator_signoff_required: true,
        insured_transit_mandatory: true
      }
    end
  end
end
