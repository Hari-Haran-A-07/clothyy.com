# frozen_string_literal: true

require_relative '../services/bespoke_gifting_allowance'

RSpec.describe Loyalty::BespokeGiftingAllowance do
  subject(:calculator) { described_class.new }

  describe '#evaluate_gifting_budget' do
    it 'awards ATELIER_ELITE base allowance plus high-spend milestone bonus' do
      result = calculator.evaluate_gifting_budget(
        tier: 'ATELIER_ELITE',
        annual_spend_eur: 65_000,
        already_redeemed_eur: 500
      )

      expect(result[:total_budget_eur]).to eq(2_900)
      expect(result[:remaining_budget_eur]).to eq(2_400)
      expect(result[:complimentary_gifts]).to include('BESPOKE_TRAVEL_CASE')
      expect(result[:white_glove_courier_waiver]).to be true
    end

    it 'clamps remaining budget to zero when redemptions exceed allowance' do
      result = calculator.evaluate_gifting_budget(
        tier: 'SILVER',
        annual_spend_eur: 2_000,
        already_redeemed_eur: 200
      )

      expect(result[:total_budget_eur]).to eq(120)
      expect(result[:remaining_budget_eur]).to eq(0)
      expect(result[:white_glove_courier_waiver]).to be false
    end
  end
end
