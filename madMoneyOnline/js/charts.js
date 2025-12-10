document.addEventListener("DOMContentLoaded", () => {

    // DASHBOARD - Spending by Category
    if (document.getElementById("spendingCategoryChart")) {
        new Chart(spendingCategoryChart, {
            type: 'doughnut',
            data: {
                labels: ['Rent', 'Groceries', 'Transportation', 'Entertainment'],
                datasets: [{
                    data: [900, 320, 180, 140],
                    backgroundColor: ['#FF6384', '#36A2EB', '#FFCE56', '#8BC34A']
                }]
            }
        });
    }

    // DASHBOARD - Income vs Expenses
    if (document.getElementById("incomeExpenseChart")) {
        new Chart(incomeExpenseChart, {
            type: 'bar',
            data: {
                labels: ['Income', 'Expenses'],
                datasets: [{
                    data: [3200, 2150],
                    backgroundColor: ['#4CAF50', '#F44336']
                }]
            }
        });
    }

    // ACCOUNTS
    if (document.getElementById("accountsChart")) {
        new Chart(accountsChart, {
            type: 'pie',
            data: {
                labels: ['Checking', 'Savings', 'Cash'],
                datasets: [{
                    data: [3200, 5600, 150],
                    backgroundColor: ['#42A5F5', '#66BB6A', '#FFA726']
                }]
            }
        });
    }

    // BUDGETS
    if (document.getElementById("budgetChart")) {
        new Chart(budgetChart, {
            type: 'bar',
            data: {
                labels: ['Groceries', 'Transportation', 'Entertainment'],
                datasets: [{
                    label: 'Used %',
                    data: [65, 60, 70],
                    backgroundColor: ['#03A9F4', '#8BC34A', '#FF9800']
                }]
            }
        });
    }

    // EXPENSES
    if (document.getElementById("expensesChart")) {
        new Chart(expensesChart, {
            type: 'bar',
            data: {
                labels: ['Groceries', 'Utilities', 'Transportation', 'Entertainment'],
                datasets: [{
                    label: 'Amount',
                    data: [260, 95, 90, 70],
                    backgroundColor: '#E91E63'
                }]
            }
        });
    }

    // INCOME
    if (document.getElementById("incomeChart")) {
        new Chart(incomeChart, {
            type: 'line',
            data: {
                labels: ['Nov 1', 'Nov 7', 'Nov 14'],
                datasets: [{
                    label: 'Income',
                    data: [1200, 240, 1600],
                    borderColor: '#2196F3',
                    tension: 0.4
                }]
            }
        });
    }

    // SAVINGS
    if (document.getElementById("savingsChart")) {
        new Chart(savingsChart, {
            type: 'doughnut',
            data: {
                labels: ['Emergency (40%)', 'Vacation (20%)', 'Laptop (70%)'],
                datasets: [{
                    data: [40, 20, 70],
                    backgroundColor: ['#FF5722', '#009688', '#9C27B0']
                }]
            }
        });
    }

    // INVESTMENTS
    if (document.getElementById("investmentsChart")) {
        new Chart(investmentsChart, {
            type: 'pie',
            data: {
                labels: ['VOO', 'AAPL', 'BTC'],
                datasets: [{
                    data: [2500, 1200, 900],
                    backgroundColor: ['#3F51B5', '#00ACC1', '#FFCA28']
                }]
            }
        });
    }

    // FINANCIAL HISTORY
    if (document.getElementById("historyChart")) {
        new Chart(historyChart, {
            type: 'line',
            data: {
                labels: ['Nov 13', 'Nov 14', 'Nov 15'],
                datasets: [{
                    data: [-95.20, 1600, -52.80],
                    borderColor: '#673AB7',
                    tension: 0.3
                }]
            }
        });
    }

        // =======================
// Investments Chart (LIVE DB DATA)
// =======================
if (document.getElementById("investmentsChart")) {

    const ctx = document.getElementById("investmentsChart").getContext("2d");

    // Safety: if page loads before PHP injects arrays
    if (!investmentLabels || !investmentValues) {
        console.warn("No investment data loaded.");
    } else {
        const total = investmentValues.reduce((a, b) => a + b, 0);
        const percentages = investmentValues.map(v => ((v / total) * 100).toFixed(1));

        new Chart(ctx, {
            type: 'pie',   // change to bar/line as you want
            data: {
                labels: investmentLabels.map((name, i) =>
                    `${name} (${percentages[i]}%)`
                ),
                datasets: [{
                    label: "Investment Allocation",
                    data: investmentValues,
                    backgroundColor: [
                        "#3F51B5", "#00ACC1", "#FFCA28",
                        "#8BC34A", "#E91E63", "#9C27B0"
                    ],
                    borderWidth: 1
                }]
            },
            options: {
                responsive: true,
                plugins: {
                    legend: { position: 'top' }
                }
            }
        });
    }
}




















});
