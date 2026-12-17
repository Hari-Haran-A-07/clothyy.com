using System;

namespace FinancialLedger.Services
{
    public class AuctionSettlementBreakdown
    {
        public decimal HammerPriceEur { get; set; }
        public decimal BuyersPremiumEur { get; set; }
        public decimal ConservationRoyaltyEur { get; set; }
        public decimal TotalBuyerPayableEur { get; set; }
        public decimal NetAtelierPayoutEur { get; set; }
    }

    /// <summary>
    /// Computes tiered auction buyer's premium, archival conservation royalties, and net atelier payout
    /// for private couture runway auctions.
    /// </summary>
    public class AuctionSettlementCalculator
    {
        private const decimal Tier1ThresholdEur = 50_000m;
        private const decimal Tier2ThresholdEur = 250_000m;
        private const decimal ConservationRoyaltyRate = 0.025m;
        private const decimal SellerCommissionRate = 0.08m;

        public AuctionSettlementBreakdown CalculateSettlement(decimal hammerPriceEur, bool includeConservationRoyalty = true)
        {
            if (hammerPriceEur <= 0m)
            {
                throw new ArgumentException("Hammer price must be strictly positive.", nameof(hammerPriceEur));
            }

            decimal tier1Slice = Math.Min(hammerPriceEur, Tier1ThresholdEur);
            decimal tier2Slice = Math.Max(0m, Math.Min(hammerPriceEur, Tier2ThresholdEur) - Tier1ThresholdEur);
            decimal tier3Slice = Math.Max(0m, hammerPriceEur - Tier2ThresholdEur);

            // 20% on first 50k, 15% from 50k to 250k, 10% above 250k
            decimal buyersPremium = Math.Round(
                (tier1Slice * 0.20m) + (tier2Slice * 0.15m) + (tier3Slice * 0.10m),
                2);

            decimal conservationRoyalty = includeConservationRoyalty
                ? Math.Round(hammerPriceEur * ConservationRoyaltyRate, 2)
                : 0m;

            decimal sellerCommission = Math.Round(hammerPriceEur * SellerCommissionRate, 2);

            return new AuctionSettlementBreakdown
            {
                HammerPriceEur = hammerPriceEur,
                BuyersPremiumEur = buyersPremium,
                ConservationRoyaltyEur = conservationRoyalty,
                TotalBuyerPayableEur = hammerPriceEur + buyersPremium + conservationRoyalty,
                NetAtelierPayoutEur = hammerPriceEur - sellerCommission
            };
        }
    }
}
