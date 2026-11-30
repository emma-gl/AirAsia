
PRAGMA foreign_keys = ON;


DROP TABLE IF EXISTS REDEMPTION;
DROP TABLE IF EXISTS ACCOUNT;
DROP TABLE IF EXISTS GIFTCARD;
DROP TABLE IF EXISTS "USER";

CREATE TABLE USER (
    userId  INTEGER PRIMARY KEY AUTOINCREMENT,             
    userName    VARCHAR(100) NOT NULL UNIQUE,                        
    password    VARCHAR(100) NOT NULL,                             
    firstName   VARCHAR(100) NOT NULL,                              
    lastName    VARCHAR(100) NOT NULL,                             
    role    VARCHAR(100) NOT NULL CHECK (role IN ('Admin', 'Customer')) 
);

-- Account table data structure
CREATE TABLE ACCOUNT (
    accountId    INTEGER      PRIMARY KEY AUTOINCREMENT,  -- int(11), auto, primary
    userId       INT          NOT NULL,                   -- int(11)
    accountType  VARCHAR(100) NOT NULL,                   -- varchar(100)
    points       INT          NOT NULL CHECK (points >= 0) -- int(50)
);

-- Gift card table data structure
CREATE TABLE GIFTCARD (
    cardId     INTEGER      PRIMARY KEY AUTOINCREMENT,              -- int(11), auto, primary
    cardName   VARCHAR(100) NOT NULL CHECK (length(cardName) BETWEEN 1 AND 100),
    cardType   VARCHAR(100) NOT NULL,                               -- varchar(100)
    cardValue  FLOAT        NOT NULL CHECK (cardValue > 0),         -- float(10)
    points     INT          NOT NULL CHECK (points > 0)             -- int(50): points required to redeem
);

CREATE TABLE REDEMPTION (
    redeemId    INTEGER PRIMARY KEY AUTOINCREMENT,        
    date    VARCHAR(100) NOT NULL,                          
    accountId   INT NOT NULL    REFERENCES ACCOUNT (accountId) ON DELETE RESTRICT,
    cardId  INT NOT NULL    REFERENCES GIFTCARD (cardId) ON DELETE RESTRICT,
    pointsRedeemed  INT NOT NULL CHECK (pointsRedeemed > 0)
);

CREATE INDEX idx_account_user      ON ACCOUNT (userId);
CREATE INDEX idx_redemption_account ON REDEMPTION (accountId);
CREATE INDEX idx_redemption_card    ON REDEMPTION (cardId);
