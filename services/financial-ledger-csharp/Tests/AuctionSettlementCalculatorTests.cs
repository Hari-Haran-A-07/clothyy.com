using System;
using FinancialLedger.Services;
using Xunit;

namespace FinancialLedger.Tests
{
    public class AuctionSettlementCalculatorTests
    {
        private readonly AuctionSettlementCalculator _calculator = new();

        [Fact]
        public void CalculateSettlement_SingleTierHammerPrice_AppliesTwentyPercentPremium()
        {
            var result = _calculator.CalculateSettlement(40_000m, includeConservationRoyalty: true);

            // Premium: 40,000 * 0.20 = 8,000
            // Royalty: 40,000 * 0.025 = 1,000
            // Seller net: 40,000 - (40,000 * 0.08) = 36,800
            Assert.Equal(8_000m, result.BuyersPremiumEur);
            Assert.Equal(1_000m, result.ConservationRoyaltyEur);
            Assert.Equal(49_000m, result.TotalBuyerPayableEur);
            Assert.Equal(36_800m, result.NetAtelierPayoutEur);
        }

        [Fact]
        public void CalculateSettlement_MultiTierHammerPrice_BlendsTieredPremiums()
        {
            // 300,000: 50k @ 20% (10k) + 200k @ 15% (30k) + 50k @ 10% (5k) = 45,000
            var result = _calculator.CalculateSettlement(300_000m, includeConservationRoyalty: false);

            Assert.Equal(45_000m, result.BuyersPremiumEur);
            Assert.Equal(0m, result.ConservationRoyaltyEur);
            Assert.Equal(345_000m, result.TotalBuyerPayableEur);
            Assert.Equal(276_000m, result.NetAtelierPayoutEur);
        }

        [Fact]
        public void CalculateSettlement_NonPositiveHammerPrice_ThrowsArgumentException()
        {
            Assert.Throws<ArgumentException>(() => _calculator.CalculateSettlement(0m));
            Assert.Throws<ArgumentException>(() => _calculator.CalculateSettlement(-500m));
        }
    }
}
