<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <meta name="csrf-token" content="{{ csrf_token() }}">
    <title>Transaction Receipt</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
    <style>
        /* Professional Receipt Styling */
        body {
            background-color: #f8f9fa;
            font-family: 'Arial', 'Helvetica', sans-serif;
            margin: 0;
            padding: 20px;
        }

        .receipt-container {
            width: 100%;
            max-width: 800px;
            background: white;
            padding: 40px;
            margin: 0 auto;
            border-radius: 8px;
            box-shadow: 0 0 20px rgba(0,0,0,0.1);
            position: relative;
            overflow: hidden;
        }

        .receipt-watermark {
            position: absolute;
            top: 50%;
            left: 50%;
            transform: translate(-50%, -50%) rotate(-45deg);
            font-size: 120px;
            font-weight: bold;
            color: rgba(0, 123, 255, 0.05);
            z-index: 0;
            white-space: nowrap;
            pointer-events: none;
        }

        .receipt-logo {
            text-align: center;
            margin-bottom: 25px;
            position: relative;
            z-index: 1;
        }

        .receipt-logo h1 {
            font-size: 32px;
            font-weight: bold;
            color: #1a365d;
            margin: 0;
            letter-spacing: 1px;
            text-transform: uppercase;
        }

        .receipt-logo h2 {
            font-size: 18px;
            color: #2d3748;
            margin: 8px 0 5px 0;
            font-weight: 600;
        }

        .receipt-logo p {
            font-size: 14px;
            color: #718096;
            margin: 0;
            line-height: 1.4;
        }

        .receipt-divider {
            height: 3px;
            background: linear-gradient(90deg, #1a365d 0%, #4299e1 50%, #1a365d 100%);
            margin: 25px 0;
            position: relative;
            z-index: 1;
        }

        .receipt-divider:after {
            content: '';
            position: absolute;
            top: -2px;
            left: 0;
            right: 0;
            height: 7px;
            background: transparent;
            border-top: 1px dashed rgba(0, 0, 0, 0.1);
            border-bottom: 1px dashed rgba(0, 0, 0, 0.1);
        }

        .receipt-header {
            display: flex;
            justify-content: space-between;
            align-items: flex-start;
            margin-bottom: 25px;
            position: relative;
            z-index: 1;
            padding: 20px;
            background: linear-gradient(135deg, #f7fafc 0%, #edf2f7 100%);
            border-radius: 8px;
            border: 1px solid #e2e8f0;
        }

        .receipt-header-left h3 {
            font-size: 20px;
            font-weight: bold;
            color: #2d3748;
            margin: 0 0 10px 0;
        }

        .receipt-header-left p {
            font-size: 14px;
            color: #718096;
            margin: 0;
        }

        .receipt-header-right {
            text-align: right;
        }

        .receipt-number {
            font-size: 18px;
            font-weight: bold;
            color: #1a365d;
            margin: 0 0 5px 0;
        }

        .receipt-date {
            font-size: 14px;
            color: #718096;
            margin: 0;
        }

        .receipt-section {
            margin-bottom: 25px;
            position: relative;
            z-index: 1;
        }

        .receipt-section-title {
            font-size: 16px;
            font-weight: 600;
            color: #2d3748;
            margin: 0 0 15px 0;
            padding-bottom: 8px;
            border-bottom: 2px solid #e2e8f0;
        }

        .receipt-row {
            display: flex;
            justify-content: space-between;
            padding: 10px 0;
            border-bottom: 1px dashed #e2e8f0;
        }

        .receipt-row:last-child {
            border-bottom: none;
        }

        .receipt-label {
            font-weight: 500;
            color: #4a5568;
            flex: 1;
        }

        .receipt-value {
            font-weight: 600;
            color: #2d3748;
            text-align: right;
            flex: 1;
        }

        .receipt-total-section {
            background: linear-gradient(135deg, #f7fafc 0%, #edf2f7 100%);
            padding: 20px;
            border-radius: 8px;
            margin: 25px 0;
            border: 1px solid #e2e8f0;
            position: relative;
            z-index: 1;
        }

        .receipt-total-row {
            display: flex;
            justify-content: space-between;
            padding: 8px 0;
            font-size: 16px;
        }

        .receipt-grand-total {
            display: flex;
            justify-content: space-between;
            padding: 15px 0 0 0;
            margin-top: 15px;
            border-top: 2px solid #cbd5e0;
            font-size: 18px;
            font-weight: bold;
            color: #1a365d;
        }

        .amount-deposit {
            color: #38a169;
            font-weight: bold;
        }

        .amount-withdrawal {
            color: #e53e3e;
            font-weight: bold;
        }

        .receipt-barcode {
            text-align: center;
            margin: 30px 0;
            padding: 20px;
            background: #f7fafc;
            border-radius: 8px;
            border: 1px solid #e2e8f0;
            position: relative;
            z-index: 1;
        }

        .barcode-text {
            font-family: 'Libre Barcode 128', monospace;
            font-size: 48px;
            letter-spacing: 2px;
            color: #2d3748;
            margin: 0;
        }

        .barcode-number {
            font-family: 'Courier New', monospace;
            font-size: 14px;
            color: #718096;
            margin: 10px 0 0 0;
            letter-spacing: 1px;
        }

        .receipt-footer {
            text-align: center;
            margin-top: 30px;
            padding-top: 25px;
            border-top: 1px solid #e2e8f0;
            position: relative;
            z-index: 1;
        }

        .receipt-footer p {
            font-size: 12px;
            color: #718096;
            margin: 5px 0;
            line-height: 1.4;
        }

        .receipt-footer strong {
            color: #4a5568;
            font-weight: 600;
        }

        .receipt-stamp {
            position: absolute;
            right: 30px;
            bottom: 30px;
            width: 120px;
            height: 120px;
            border: 2px solid #e53e3e;
            border-radius: 50%;
            display: flex;
            align-items: center;
            justify-content: center;
            transform: rotate(-15deg);
            opacity: 0.8;
            z-index: 1;
        }

        .stamp-text {
            font-size: 14px;
            font-weight: bold;
            color: #e53e3e;
            text-align: center;
            text-transform: uppercase;
            letter-spacing: 1px;
        }

        /* Print-specific styles */
        @media print {
            body {
                background: white !important;
                padding: 0 !important;
                margin: 0 !important;
            }

            .receipt-container {
                width: 80mm !important;
                max-width: 80mm !important;
                padding: 15px !important;
                margin: 0 auto !important;
                box-shadow: none !important;
                border: none !important;
                min-height: 100vh !important;
            }

            .receipt-logo h1 {
                font-size: 20px !important;
            }

            .receipt-logo h2 {
                font-size: 14px !important;
            }

            .receipt-header {
                padding: 10px !important;
            }

            .receipt-header-left h3 {
                font-size: 16px !important;
            }

            .receipt-number {
                font-size: 14px !important;
            }

            .receipt-section-title {
                font-size: 13px !important;
            }

            .receipt-row {
                font-size: 11px !important;
                padding: 5px 0 !important;
            }

            .receipt-grand-total {
                font-size: 14px !important;
            }

            .barcode-text {
                font-size: 32px !important;
            }

            .receipt-stamp {
                width: 80px !important;
                height: 80px !important;
                right: 15px !important;
                bottom: 15px !important;
            }

            .stamp-text {
                font-size: 10px !important;
            }

            .receipt-footer p {
                font-size: 9px !important;
            }

            @page {
                margin: 0;
                size: auto;
            }
        }

        /* Responsive adjustments */
        @media (max-width: 768px) {
            .receipt-container {
                padding: 20px;
            }

            .receipt-logo h1 {
                font-size: 24px;
            }

            .receipt-header {
                flex-direction: column;
                align-items: stretch;
            }

            .receipt-header-right {
                text-align: left;
                margin-top: 10px;
            }
        }
    </style>
</head>
<body>
    <div class="receipt-container">
        <div class="receipt-watermark">OFFICIAL RECEIPT</div>

        <div class="receipt-logo">
            <h1>COOPERATIVE SAVINGS BANK</h1>
            <h2>TRANSACTION RECEIPT</h2>
            <p>Authorized Financial Transaction Document</p>
            <p>Member Savings Account Transaction</p>
        </div>

        <div class="receipt-divider"></div>

        <div class="receipt-header">
            <div class="receipt-header-left">
                <h3>TRANSACTION DETAILS</h3>
                <p id="transactionDateTime">{{ date('F j, Y h:i:s A') }}</p>
            </div>
            <div class="receipt-header-right">
                <p class="receipt-number">RECEIPT #: <span id="receiptNumber"></span></p>
                <p class="receipt-date">REFERENCE: <span id="referenceNumber"></span></p>
            </div>
        </div>

        <div class="receipt-section">
            <h4 class="receipt-section-title">MEMBER INFORMATION</h4>
            <div class="receipt-row">
                <span class="receipt-label">Member Name:</span>
                <span class="receipt-value" id="memberName"></span>
            </div>
            <div class="receipt-row">
                <span class="receipt-label">Member Number:</span>
                <span class="receipt-value" id="memberNumber"></span>
            </div>
            <div class="receipt-row">
                <span class="receipt-label">Transaction Branch:</span>
                <span class="receipt-value" id="branchName"></span>
            </div>
            <div class="receipt-row">
                <span class="receipt-label">Processed By:</span>
                <span class="receipt-value" id="tellerName"></span>
            </div>
        </div>

        <div class="receipt-section">
            <h4 class="receipt-section-title">TRANSACTION SUMMARY</h4>
            <div class="receipt-row">
                <span class="receipt-label">Transaction Type:</span>
                <span class="receipt-value">
                    <strong id="transactionTypeText"></strong>
                </span>
            </div>
            <div class="receipt-row">
                <span class="receipt-label">Payment Method:</span>
                <span class="receipt-value" id="paymentMethod"></span>
            </div>
            <div class="receipt-row">
                <span class="receipt-label">Transaction Amount:</span>
                <span class="receipt-value" id="transactionAmount"></span>
            </div>
            <div class="receipt-row">
                <span class="receipt-label">Description:</span>
                <span class="receipt-value" id="description">-</span>
            </div>
        </div>

        <div class="receipt-total-section">
            <h4 class="receipt-section-title">ACCOUNT BALANCE SUMMARY</h4>
            <div class="receipt-total-row">
                <span class="receipt-label">Previous Balance:</span>
                <span class="receipt-value" id="previousBalance"></span>
            </div>
            <div class="receipt-total-row">
                <span class="receipt-label">Transaction Amount:</span>
                <span class="receipt-value" id="transactionAmount2"></span>
            </div>
            <div class="receipt-grand-total">
                <span class="receipt-label">NEW ACCOUNT BALANCE:</span>
                <span class="receipt-value" id="newBalance"></span>
            </div>
        </div>

        <div class="receipt-barcode">
            <p class="barcode-text" id="barcodeText"></p>
            <p class="barcode-number" id="barcodeNumber"></p>
        </div>

        <div class="receipt-footer">
            <p><strong>This is an official transaction receipt. Please keep it for your records.</strong></p>
            <p>Transaction Status: <strong>COMPLETED & VERIFIED</strong></p>
            <p>All transactions are subject to terms and conditions</p>
            <p>For inquiries: Customer Service - 0800-123-456 | Email: support@savingsbank.com</p>
            <p>Website: www.savingsbank.com | Address: 123 Banking Street, Financial District</p>
            <p style="font-size: 10px; color: #a0aec0;" id="generatedDateTime"></p>
        </div>

        <div class="receipt-stamp">
            <div class="stamp-text">PAID<br>&<br>VERIFIED</div>
        </div>
    </div>

    <script>
        // Function to get URL parameters
        function getUrlParameter(name) {
            name = name.replace(/[\[]/, '\\[').replace(/[\]]/, '\\]');
            var regex = new RegExp('[\\?&]' + name + '=([^&#]*)');
            var results = regex.exec(location.search);
            return results === null ? '' : decodeURIComponent(results[1].replace(/\+/g, ' '));
        }

        // Function to format currency
        function formatCurrency(amount) {
            return '$' + parseFloat(amount).toLocaleString('en-US', {
                minimumFractionDigits: 2,
                maximumFractionDigits: 2
            });
        }

        // Function to populate receipt data
        function populateReceiptData(data) {
            const now = new Date();
            const transactionDate = new Date(data.transaction_date || now);

            // Set receipt data
            document.getElementById('receiptNumber').textContent = data.transaction_id || 'N/A';
            document.getElementById('referenceNumber').textContent = data.reference || 'SAV-' + Date.now().toString().slice(-6);
            document.getElementById('memberName').textContent = data.member_name || 'N/A';
            document.getElementById('memberNumber').textContent = data.member_number || 'N/A';
            document.getElementById('branchName').textContent = data.branch_name || 'Head Office';
            document.getElementById('tellerName').textContent = data.teller_name || 'System';

            // Transaction type with color
            const transactionType = data.transaction_type || 'deposit';
            const transactionTypeElement = document.getElementById('transactionTypeText');
            transactionTypeElement.textContent = transactionType.toUpperCase();
            transactionTypeElement.className = transactionType === 'deposit' ? 'amount-deposit' : 'amount-withdrawal';

            // Transaction amount
            const amount = parseFloat(data.amount) || 0;
            const formattedAmount = formatCurrency(amount);
            const transactionAmountElement = document.getElementById('transactionAmount');
            transactionAmountElement.textContent = (transactionType === 'deposit' ? '+' : '-') + formattedAmount;
            transactionAmountElement.className = transactionType === 'deposit' ? 'amount-deposit' : 'amount-withdrawal';

            // Transaction amount for balance section
            const transactionAmount2Element = document.getElementById('transactionAmount2');
            transactionAmount2Element.textContent = (transactionType === 'deposit' ? '+' : '-') + formattedAmount;
            transactionAmount2Element.className = transactionType === 'deposit' ? 'amount-deposit' : 'amount-withdrawal';

            // Payment method
            document.getElementById('paymentMethod').textContent = (data.payment_method || 'cash').toUpperCase();

            // Description
            if (data.description) {
                document.getElementById('description').textContent = data.description;
            }

            // Balances
            const previousBalance = parseFloat(data.previous_balance) || 0;
            const newBalance = parseFloat(data.new_balance) || previousBalance + (transactionType === 'deposit' ? amount : -amount);

            document.getElementById('previousBalance').textContent = formatCurrency(previousBalance);
            document.getElementById('newBalance').textContent = formatCurrency(newBalance);

            // Barcode
            document.getElementById('barcodeText').textContent = data.transaction_id || 'TRN-' + Date.now();
            document.getElementById('barcodeNumber').textContent = 'REF: ' + (data.transaction_id || 'TRN-' + Date.now());

            // Date and time
            document.getElementById('transactionDateTime').textContent = transactionDate.toLocaleDateString('en-US', {
                weekday: 'long',
                year: 'numeric',
                month: 'long',
                day: 'numeric',
                hour: '2-digit',
                minute: '2-digit',
                second: '2-digit'
            });

            document.getElementById('generatedDateTime').textContent =
                'Receipt generated on ' + now.toLocaleDateString('en-US', {
                    year: 'numeric',
                    month: 'long',
                    day: 'numeric',
                    hour: '2-digit',
                    minute: '2-digit',
                    second: '2-digit'
                });
        }

        // Check if we have data in URL parameters
        const urlParams = new URLSearchParams(window.location.search);
        if (urlParams.toString()) {
            // Get data from URL parameters
            const receiptData = {
                transaction_id: getUrlParameter('transaction_id'),
                member_name: getUrlParameter('member_name'),
                member_number: getUrlParameter('member_number'),
                transaction_type: getUrlParameter('transaction_type'),
                amount: getUrlParameter('amount'),
                payment_method: getUrlParameter('payment_method'),
                previous_balance: getUrlParameter('previous_balance'),
                new_balance: getUrlParameter('new_balance'),
                branch_name: getUrlParameter('branch_name'),
                teller_name: getUrlParameter('teller_name'),
                description: getUrlParameter('description'),
                transaction_date: getUrlParameter('transaction_date'),
                reference: getUrlParameter('reference')
            };

            populateReceiptData(receiptData);
        } else {
            // Try to get data from session storage
            const receiptData = JSON.parse(sessionStorage.getItem('receiptData') || '{}');
            if (receiptData.transaction_id) {
                populateReceiptData(receiptData);
            }
        }

        // Auto-print if specified
        if (getUrlParameter('print') === 'true') {
            window.addEventListener('load', function() {
                setTimeout(function() {
                    window.print();

                    // Close window after printing (if opened in new window)
                    if (window.opener) {
                        setTimeout(function() {
                            window.close();
                        }, 500);
                    }
                }, 1000);
            });
        }
    </script>
</body>
</html>
