using System;

namespace FinancialLedger.Services
{
    public enum ArchiveConditionGrade
    {
        MuseumMint,
        RunwayPristine,
        CollectorWear,
        RestorationNeeded
    }

    public class BuybackValuationResult
    {
        public decimal OriginalPrice { get; set; }
        public decimal EstimatedOffer { get; set; }
        public decimal RarityMultiplier { get; set; }
        public bool ProvenanceVerified { get; set; }
    }

    public class ArchiveBuybackValuator
    {
        public BuybackValuationResult CalculateBuybackOffer(
            decimal originalPrice,
            ArchiveConditionGrade condition,
            int editionSize,
            bool hasValidZkpCertificate)
        {
            if (originalPrice <= 0 || editionSize <= 0)
            {
                throw new ArgumentException("Original price and edition size must be positive.");
            }

            decimal conditionFactor = condition switch
            {
                ArchiveConditionGrade.MuseumMint => 0.92m,
                ArchiveConditionGrade.RunwayPristine => 0.80m,
                ArchiveConditionGrade.CollectorWear => 0.62m,
                ArchiveConditionGrade.RestorationNeeded => 0.40m,
                _ => 0.50m
            };

            decimal rarityMultiplier = editionSize <= 10 ? 1.35m : (editionSize <= 50 ? 1.15m : 1.00m);
            decimal provenanceFactor = hasValidZkpCertificate ? 1.00m : 0.75m;

            decimal offer = Math.Round(originalPrice * conditionFactor * rarityMultiplier * provenanceFactor, 2);

            return new BuybackValuationResult
            {
                OriginalPrice = originalPrice,
                EstimatedOffer = offer,
                RarityMultiplier = rarityMultiplier,
                ProvenanceVerified = hasValidZkpCertificate
            };
        }
    }
}
