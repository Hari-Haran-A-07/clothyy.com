# frozen_string_literal: true

require_relative '../services/archival_loan_evaluator'

RSpec.describe Loyalty::ArchivalLoanEvaluator do
  subject(:evaluator) { described_class.new }

  describe '#evaluate_loan_request' do
    it 'grants deposit-free loan for ATELIER_ELITE with climate attestation' do
      result = evaluator.evaluate_loan_request(
        tier: 'ATELIER_ELITE',
        appraised_value_eur: 48_000,
        requested_days: 10,
        climate_attested: true
      )

      expect(result[:approved]).to be true
      expect(result[:security_deposit_eur]).to eq(0.0)
      expect(result[:curator_signoff_required]).to be false
      expect(result[:insured_transit_mandatory]).to be true
    end

    it 'denies loan when climate attestation is missing or duration exceeds tier cap' do
      missing_climate = evaluator.evaluate_loan_request(
        tier: 'PLATINUM',
        appraised_value_eur: 20_000,
        requested_days: 5,
        climate_attested: false
      )
      expect(missing_climate[:approved]).to be false
      expect(missing_climate[:reason]).to eq('CLIMATE_PRESERVATION_ATTESTATION_REQUIRED')

      over_duration = evaluator.evaluate_loan_request(
        tier: 'PLATINUM',
        appraised_value_eur: 20_000,
        requested_days: 12,
        climate_attested: true
      )
      expect(over_duration[:approved]).to be false
      expect(over_duration[:reason]).to eq('LOAN_DURATION_EXCEEDS_MAX_7_DAYS')
    end
  end
end
