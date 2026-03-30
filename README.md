# Challenge: Transactional Wallet System

## Problem

Implement a simple wallet system where users can:

1. Deposit money
2. Withdraw money
3. Transfer money between users

## Requirements

#### Entities

- User
- Wallet
- Transaction

#### Functional Rules

- A user has one wallet
- Wallet balance must never go negative
- Transfers must be atomic (no partial updates)
- Every operation must create a transaction record
- Support transaction types:
  - deposit
  - withdraw
  - transfer
