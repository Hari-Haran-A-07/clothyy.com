using System;
using FinancialLedger.Services;
using Xunit;

namespace FinancialLedger.Tests
{
    public class VatRefundCalculatorTests
    {
        private readonly VatRefundCalculator _calculator = new();

        [Fact]
        public void CalculateExportRefund_ValidParisPurchaseForUsResident_ComputesNetVatReclaim()
        {
            // 12,000 EUR in FR (20% VAT) -> VAT portion = 2,000 EUR; 12% fee = 240 EUR; net = 1,760 EUR
            var result = _calculator.CalculateExportRefund("FR", "US", 12_000m, customsExportStamped: true);

            Assert.True(result.Eligible);
            Assert.Equal("ELIGIBLE", result.Reason);
            Assert.Equal(2_000m, result.StandardVatAmount);
            Assert.Equal(240m, result.ProcessingFee);
            Assert.Equal(1_760m, result.NetRefundAmount);
        }

        [Fact]
        public void CalculateExportRefund_RejectsDomesticResidentOrMissingCustomsStamp()
        {
            var domestic = _calculator.CalculateExportRefund("IT", "IT", 5_000m, customsExportStamped: true);
            Assert.False(domestic.Eligible);
            Assert.Equal("DOMESTIC_RESIDENT_NOT_ELIGIBLE", domestic.Reason);

            var unstamped = _calculator.CalculateExportRefund("FR", "JP", 5_000m, customsExportStamped: false);
            Assert.False(unstamped.Eligible);
            Assert.Equal("CUSTOMS_EXPORT_STAMP_REQUIRED", unstamped.Reason);

            var belowMin = _calculator.CalculateExportRefund("FR", "US", 80m, customsExportStamped: true);
            Assert.False(belowMin.Eligible);
            Assert.Equal("BELOW_MINIMUM_INVOICE_THRESHOLD", belowMin.Reason);
        }
    }
}
