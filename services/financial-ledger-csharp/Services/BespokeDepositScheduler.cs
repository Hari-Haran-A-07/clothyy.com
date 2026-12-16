using System;
using System.Collections.Generic;

namespace FinancialLedger.Services
{
    public class BespokeMilestone
    {
        public string PhaseName { get; set; } = string.Empty;
        public decimal Percentage { get; set; }
        public decimal Amount { get; set; }
        public DateTime DueDateUtc { get; set; }
    }

    public class BespokeDepositScheduler
    {
        private const decimal PatternDepositPct = 0.40m;
        private const decimal ToileFittingPct = 0.35m;
        private const decimal FinalDeliveryPct = 0.25m;

        public IReadOnlyList<BespokeMilestone> BuildInstallmentSchedule(decimal totalCommissionAmount, DateTime commissionStartUtc)
        {
            if (totalCommissionAmount <= 0)
            {
                throw new ArgumentException("Commission amount must be strictly positive.", nameof(totalCommissionAmount));
            }

            decimal first = Math.Round(totalCommissionAmount * PatternDepositPct, 2);
            decimal second = Math.Round(totalCommissionAmount * ToileFittingPct, 2);
            decimal third = totalCommissionAmount - first - second;

            return new List<BespokeMilestone>
            {
                new()
                {
                    PhaseName = "Pattern & Fabric Reservation Deposit",
                    Percentage = PatternDepositPct,
                    Amount = first,
                    DueDateUtc = commissionStartUtc
                },
                new()
                {
                    PhaseName = "Muslin Toile & Second Fitting",
                    Percentage = ToileFittingPct,
                    Amount = second,
                    DueDateUtc = commissionStartUtc.AddDays(21)
                },
                new()
                {
                    PhaseName = "Final Finishing & Atelier Delivery",
                    Percentage = FinalDeliveryPct,
                    Amount = third,
                    DueDateUtc = commissionStartUtc.AddDays(45)
                }
            };
        }
    }
}
