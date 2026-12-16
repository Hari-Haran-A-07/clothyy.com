using System;
using System.Linq;
using Xunit;
using FinancialLedger.Services;

namespace FinancialLedger.Tests
{
    public class BespokeDepositSchedulerTests
    {
        private readonly BespokeDepositScheduler _scheduler = new();

        [Fact]
        public void BuildInstallmentSchedule_ReconcilesExactTotal()
        {
            decimal total = 18543.33m;
            var start = new DateTime(2026, 12, 20, 10, 0, 0, DateTimeKind.Utc);

            var milestones = _scheduler.BuildInstallmentSchedule(total, start);

            Assert.Equal(3, milestones.Count);
            Assert.Equal(total, milestones.Sum(m => m.Amount));
            Assert.Equal(start.AddDays(21), milestones[1].DueDateUtc);
            Assert.Equal(start.AddDays(45), milestones[2].DueDateUtc);
        }

        [Fact]
        public void BuildInstallmentSchedule_ThrowsOnInvalidAmount()
        {
            Assert.Throws<ArgumentException>(() =>
                _scheduler.BuildInstallmentSchedule(0m, DateTime.UtcNow));
        }
    }
}
