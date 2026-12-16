using System;
using Xunit;
using FinancialLedger.Services;

namespace FinancialLedger.Tests
{
    public class ArchiveBuybackValuatorTests
    {
        private readonly ArchiveBuybackValuator _valuator = new();

        [Fact]
        public void CalculateBuybackOffer_AppliesRarityAppreciationForMintArchive()
        {
            var result = _valuator.CalculateBuybackOffer(
                originalPrice: 10000m,
                condition: ArchiveConditionGrade.MuseumMint,
                editionSize: 5,
                hasValidZkpCertificate: true);

            // 10000 * 0.92 * 1.35 * 1.00 = 12420.00
            Assert.Equal(12420.00m, result.EstimatedOffer);
            Assert.Equal(1.35m, result.RarityMultiplier);
            Assert.True(result.ProvenanceVerified);
        }

        [Fact]
        public void CalculateBuybackOffer_PenalizesMissingProvenanceCertificate()
        {
            var result = _valuator.CalculateBuybackOffer(
                originalPrice: 10000m,
                condition: ArchiveConditionGrade.RunwayPristine,
                editionSize: 100,
                hasValidZkpCertificate: false);

            // 10000 * 0.80 * 1.00 * 0.75 = 6000.00
            Assert.Equal(6000.00m, result.EstimatedOffer);
            Assert.False(result.ProvenanceVerified);
        }
    }
}
