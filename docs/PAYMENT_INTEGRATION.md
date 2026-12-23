\# QUICKBITE HUB – PAYMENT INTEGRATION



\## 1. Overview



QuickBite Hub is designed to support three payment methods: Cash on Delivery, M-Pesa and Credit/Debit Card.



Payment records are stored in the MySQL `payments` table.



\## 2. Supported Payment Methods



\### Cash on Delivery

Customers can choose to pay when their food is delivered.



\*\*Status:\*\* Basic payment recording is implemented.



\### M-Pesa

The planned integration uses Safaricom Daraja API to support STK Push payments.



\*\*Status:\*\* Payment records can be created with a Pending status. Live STK Push requests, callback handling and transaction verification are still pending.



\### Credit/Debit Card

Card payments are planned through a secure payment gateway.



\*\*Status:\*\* Not yet integrated.



QuickBite Hub will not store customers' raw card numbers or CVV values.



\## 3. Payment Database



The `payments` table stores:



\- `id` – Unique payment record.

\- `user\_id` – Customer who made the order.

\- `order\_id` – Related order, where provided.

\- `amount` – Payment amount.

\- `payment\_method` – Selected payment method.

\- `transaction\_reference` – Provider transaction reference, where available.

\- `status` – Payment status.

\- `created\_at` – Date and time the record was created.



\## 4. Payment Processing Flow



1\. Customer places an order.

2\. Customer selects a payment method.

3\. The system creates a payment record.

4\. The payment status is updated after the payment result is verified.

5\. The customer can receive confirmation of the payment.



\## 5. Security Requirements



\- Payment credentials must be stored securely and kept out of public repositories.

\- Payment requests and callbacks must use HTTPS in production.

\- M-Pesa callbacks must be validated before updating payment status.

\- Transaction references must be checked to prevent duplicate processing.

\- Card payments should be handled by a trusted payment gateway.



\## 6. Future Improvements



\- Complete Safaricom Daraja STK Push integration.

\- Implement secure M-Pesa callback processing.

\- Add payment confirmation and transaction tracking.

\- Integrate a card payment gateway.

\- Provide customers with payment receipts and history.

