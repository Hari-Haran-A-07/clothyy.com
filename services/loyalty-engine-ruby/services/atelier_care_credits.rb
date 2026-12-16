# frozen_string_literal: true

module Loyalty
  class AtelierCareCredits
    TIER_ANNUAL_CREDITS_EUR = {
      'SILVER' => 150,
      'GOLD' => 450,
      'PLATINUM' => 1_200,
      'ATELIER_ELITE' => 3_500
    }.freeze

    HERITAGE_BONUS_PER_YEAR_EUR = 50
    MAX_HERITAGE_BONUS_EUR = 500

    def calculate_restoration_allowance(tier:, garment_age_years:, claimed_this_year_eur:)
      base_credit = TIER_ANNUAL_CREDITS_EUR.fetch(tier, 0)
      heritage_bonus = [garment_age_years * HERITAGE_BONUS_PER_YEAR_EUR, MAX_HERITAGE_BONUS_EUR].min
      total_allowance = base_credit + heritage_bonus
      remaining = [total_allowance - claimed_this_year_eur, 0].max

      {
        tier: tier,
        base_credit_eur: base_credit,
        heritage_bonus_eur: heritage_bonus,
        total_allowance_eur: total_allowance,
        remaining_credit_eur: remaining,
        complimentary_courier: %w[PLATINUM ATELIER_ELITE].include?(tier)
      }
    end
  end
end
