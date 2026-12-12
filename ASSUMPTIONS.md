# Assumptions

| Gap in the brief | What I chose | Why |
|---|---|---|
| How a customer proves purchase | A unique code printed inside each box flap (hidden until the box is opened) | Cheapest for a factory: prints with the box, needs no hardware. Opening the box is the proof. |
| Code format | 12 characters, shown as `XXXX-XXXX-XXXX`, last character is a check character, no 0/O/1/I | Easy to read and type. The check character catches typos without a database call. Bad-format tries are still logged as failed tries. |
| Code guessing | 32^11 possibilities, about 7.6e16 | Guessing is not practical, especially with the limits below. |
| Code storage | Only an HMAC-SHA256 hash plus the last 4 characters | A database leak does not leak usable codes. The last 4 let the owner find a code. |
| Fraud: reuse | One atomic `UPDATE ... WHERE status='unused'`; only one request can win | Stops double-submits and parallel requests (tested with 8 processes). |
| Fraud: guessing | 5 wrong tries per account and 15 per IP in 15 minutes, then a lockout | Slows guessing and stops many fake accounts from one IP. |
| Fraud: leaked or stolen batch | Owner can cancel a single code or all unused codes in a batch | A recall or a theft needs a fast kill switch. |
| Fraud: abusers | Owner can block an account; overview lists customers with 3+ wrong tries in 24 hours | Owner decides, system only flags. |
| Reward model | Points per product, set by the owner. Customers spend points on rewards. | Simple and flexible. Premium boxes can earn more. |
| Reward fulfilment | Claim takes points and stock at once and waits as `pending`. Owner marks it fulfilled, or rejects it, which refunds the points and stock. | The factory ships the reward by hand. |
| Accounts | Email and password. Two roles: customer and owner. One seeded owner. | Enough for one factory owner. No self-service owner sign-up. |
| Points expiry, tiers, email, SMS | Not included | Not required by the brief. |
| Where plain codes exist | Only in the CSV the owner downloads when generating a batch | Lost CSVs can't be recovered, so the owner must keep them safe until printing. |
| IP address | Taken from `REMOTE_ADDR` | Trusted proxy headers can be spoofed. Behind a proxy this must be changed. |
| Scale | Hundreds of customers, batches up to 1000 codes at a time | Typical for a small factory. |
