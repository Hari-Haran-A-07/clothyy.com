# frozen_string_literal: true

module Loyalty
  # Calculates seasonal VIP bespoke gifting allowances and complimentary courier tiers
  class BespokeGiftingAllowance
    TIER_GIFTS = {
      'STANDARD' => { annual_budget_eur: 0, complimentary_gifts: [], courier_waiver: false },
      'SILVER' => { annual_budget_eur: 120, complimentary_gifts: %w[CALLIGRAPHY_CARD], courier_waiver: false },
      'GOLD' => { annual_budget_eur: 350, complimentary_gifts: %w[CALLIGRAPHY_CARD MONOGRAM_LUGGAGE_TAG], courier_waiver: true },
      'PLATINUM' => { annual_budget_eur: 900, complimentary_gifts: %w[CALLIGRAPHY_CARD MONOGRAM_LUGGAGE_TAG SILK_TWILL_SCARF], courier_waiver: true },
      'ATELIER_ELITE' => { annual_budget_eur: 2_500, complimentary_gifts: %w[CALLIGRAPHY_CARD MONOGRAM_LUGGAGE_TAG SILK_TWILL_SCARF BESPOKE_TRAVEL_CASE], courier_waiver: true }
    }.freeze

    def evaluate_gifting_budget(tier:, annual_spend_eur:, already_redeemed_eur:)
      config = TIER_GIFTS.fetch(tier, TIER_GIFTS['STANDARD'])
      milestone_bonus = annual_spend_eur >= 50_000 ? 400 : (annual_spend_eur >= 20_000 ? 150 : 0)
      total_budget = config[:annual_budget_eur] + milestone_bonus
      remaining = [total_budget - already_redeemed_eur, 0].max

      {
        tier: tier,
        total_budget_eur: total_budget,
        remaining_budget_eur: remaining,
        complimentary_gifts: config[:complimentary_gifts],
        white_glove_courier_waiver: config[:courier_waiver]
      }
    end
  end
end
