using System;
using System.Collections.Generic;

namespace FinancialLedger.Services
{
    public class VatRefundEstimate
    {
        public bool Eligible { get; set; }
        public string Reason { get; set; } = string.Empty;
        public decimal GrossInvoiceAmount { get; set; }
        public decimal StandardVatAmount { get; set; }
        public decimal ProcessingFee { get; set; }
        public decimal NetRefundAmount { get; set; }
    }

    /// <summary>
    /// Computes international visitor export VAT tax-free refund eligibility and net payout
    /// across Paris, Milan, London, and Tokyo flagship salons.
    /// </summary>
    public class VatRefundCalculator
    {
        private readonly Dictionary<string, (decimal vatRate, decimal minInvoiceThreshold, decimal operatorFeeRate)> _countryRules =
            new(StringComparer.OrdinalIgnoreCase)
            {
                ["FR"] = (0.20m, 100.01m, 0.12m),
                ["IT"] = (0.22m, 70.01m, 0.12m),
                ["JP"] = (0.10m, 5000m, 0.10m),
                ["CH"] = (0.081m, 300.00m, 0.15m)
            };

        public VatRefundEstimate CalculateExportRefund(
            string purchaseCountryCode,
            string buyerResidenceCountryCode,
            decimal grossInvoiceAmount,
            bool customsExportStamped)
        {
            if (grossInvoiceAmount <= 0m)
            {
                throw new ArgumentException("Gross invoice amount must be positive.", nameof(grossInvoiceAmount));
            }

            if (string.Equals(purchaseCountryCode, buyerResidenceCountryCode, StringComparison.OrdinalIgnoreCase))
            {
                return Ineligible(grossInvoiceAmount, "DOMESTIC_RESIDENT_NOT_ELIGIBLE");
            }

            if (!customsExportStamped)
            {
                return Ineligible(grossInvoiceAmount, "CUSTOMS_EXPORT_STAMP_REQUIRED");
            }

            if (!_countryRules.TryGetValue(purchaseCountryCode, out var rule))
            {
                return Ineligible(grossInvoiceAmount, "TAX_FREE_PROGRAM_UNSUPPORTED");
            }

            if (grossInvoiceAmount < rule.minInvoiceThreshold)
            {
                return Ineligible(grossInvoiceAmount, "BELOW_MINIMUM_INVOICE_THRESHOLD");
            }

            // Extract VAT portion from tax-inclusive luxury retail total: gross * rate / (1 + rate)
            decimal vatComponent = Math.Round(grossInvoiceAmount * rule.vatRate / (1m + rule.vatRate), 2);
            decimal fee = Math.Round(vatComponent * rule.operatorFeeRate, 2);
            decimal netRefund = Math.Max(0m, vatComponent - fee);

            return new VatRefundEstimate
            {
                Eligible = true,
                Reason = "ELIGIBLE",
                GrossInvoiceAmount = grossInvoiceAmount,
                StandardVatAmount = vatComponent,
                ProcessingFee = fee,
                NetRefundAmount = netRefund
            };
        }

        private static VatRefundEstimate Ineligible(decimal gross, string reason) => new()
        {
            Eligible = false,
            Reason = reason,
            GrossInvoiceAmount = gross,
            StandardVatAmount = 0m,
            ProcessingFee = 0m,
            NetRefundAmount = 0m
        };
    }
}
