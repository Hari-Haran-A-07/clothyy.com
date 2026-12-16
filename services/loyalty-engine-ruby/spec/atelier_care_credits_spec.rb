# frozen_string_literal: true

require_relative '../services/atelier_care_credits'

RSpec.describe Loyalty::AtelierCareCredits do
  subject(:ledger) { described_class.new }

  describe '#calculate_restoration_allowance' do
    it 'computes tier allowance plus capped heritage bonus' do
      result = ledger.calculate_restoration_allowance(
        tier: 'PLATINUM',
        garment_age_years: 15,
        claimed_this_year_eur: 300
      )

      expect(result[:base_credit_eur]).to eq(1_200)
      expect(result[:heritage_bonus_eur]).to eq(500)
      expect(result[:total_allowance_eur]).to eq(1_700)
      expect(result[:remaining_credit_eur]).to eq(1_400)
      expect(result[:complimentary_courier]).to be true
    end

    it 'floors remaining credit at zero when claims exceed allowance' do
      result = ledger.calculate_restoration_allowance(
        tier: 'SILVER',
        garment_age_years: 1,
        claimed_this_year_eur: 500
      )

      expect(result[:total_allowance_eur]).to eq(200)
      expect(result[:remaining_credit_eur]).to eq(0)
      expect(result[:complimentary_courier]).to be false
    end
  end
end
