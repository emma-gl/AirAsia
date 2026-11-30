
INSERT INTO "USER" (userId, userName, password, firstName, lastName, role) VALUES
    (1, 'bsmith',  '$2y$12$eMCfs7e03ULXJiJ1X3.NmedL0XA.a8LwnqBP1S3u0/3XD0zg8XsWu', 'Brian',  'Smith',  'Admin'),
    (2, 'pjones',  '$2y$12$n635EFQ0o1MOS5gRUb8d4eFYrw10OeRYPGqbP2bZ/ZHGHrpW3gsje', 'Pat',    'Jones',  'Customer'),
    (3, 'test',    '$2y$12$KHhU64wcbaPKvB.q4vMFUujxT4tLQXZEhkWP6Sot7RzDHF7RswPb2', 'John',   'Doe',    'Customer'),
    (4, 'test2', '$2y$12$og2ZooJhulrLP8zAmOZz/ux2TZPHJUTbeIT3XlbHGagfeuR/ifJCu', 'Jane',  'Doe', 'Customer'),
    (5, 'Emma', '$2y$12$LjXAxGuB6urp0MTcL.VcNODcYHf9ujfbTsZ2DDFwAuTKwpuc3kxpe', 'Emma',  'L', 'Customer');

INSERT INTO ACCOUNT (userId, accountType, points) VALUES
    (1, 'Standard', 12500),
    (2, 'Premium',  48000),
    (3, 'Standard',  3200),
    (4, 'Platinum', 150000),
    (5, 'Premium',  27750);

INSERT INTO GIFTCARD (cardName, cardType, cardValue, points) VALUES
    ('Starbucks e-Gift Card',          'Food & Beverage', 50.00,   5000),
    ('Crumbl Voucher',                 'Food & Beverage', 25.00,   2500),
    ('Chipotle Gift Card',             'Food & Beverage', 20.00,   2000),
    ('DoorDash Gift Card',             'Food & Beverage', 75.00,   7500),
    ('Tealive Gift Card',              'Food & Beverage', 15.00,   1500),
    ('H&M Gift Card',                  'Retail',          25.00,   2500),
    ('Target Gift Card',               'Retail',          15.00,   1500),
    ('Amazon Gift Card',               'Retail',         100.00,  10000),
    ('Nike Gift Card',                 'Retail',          50.00,   5000),
    ('Sephora Gift Card',              'Retail',          40.00,   4000),
    ('Megaplex Movie Voucher',         'Entertainment',   30.00,   3000),
    ('Spotify Premium 3-Month Card',   'Entertainment',   30.00,   3200),
    ('Netflix Gift Card',              'Entertainment',   50.00,   5200),
    ('Steam Wallet Card',              'Entertainment',   20.00,   2100),
    ('AirAsia Flight Voucher',         'Travel',         200.00,  18000),
    ('Hotels.com Gift Card',           'Travel',         150.00,  15000),
    ('Grab Ride Voucher',              'Travel',          10.00,   1000),
    ('Costco Gift Card',               'Grocery',        200.00,  20000),
    ('Whole Foods Gift Card',          'Grocery',         50.00,   5000),
    ('Trader Joe''s Gift Card',        'Grocery',         25.00,   2500);

INSERT INTO REDEMPTION (date, accountId, cardId, pointsRedeemed) VALUES
    ('2026-10-04 14:22:10', 2,  1,  5000),
    ('2026-10-19 09:05:43', 2, 11,  3000),
    ('2026-11-02 18:47:31', 3, 15, 18000);