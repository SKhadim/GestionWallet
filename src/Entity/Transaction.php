<?php
namespace App\Entity;

class Transaction {
    private int $id;
    private int $walletId;
    private string $code;
    private float $montant;
    private string $dateHeure;
    private string $type;

    public function getId(): int {
        return $this->id;
    }

    public function setId(int $id): self {
        $this->id = $id;
        return $this;
    }

    public function getWalletId(): int {
        return $this->walletId;
    }

    public function setWalletId(int $walletId): self {
        $this->walletId = $walletId;
        return $this;
    }

    public function getCode(): string {
        return $this->code;
    }

    public function setCode(string $code): self {
        $this->code = $code;
        return $this;
    }

    public function getMontant(): float {
        return $this->montant;
    }

    public function setMontant(float $montant): self {
        $this->montant = $montant;
        return $this;
    }

    public function getDateHeure(): string {
        return $this->dateHeure;
    }

    public function setDateHeure(string $dateHeure): self {
        $this->dateHeure = $dateHeure;
        return $this;
    }

    public function getType(): string {
        return $this->type;
    }

    public function setType(string $type): self {
        $this->type = $type;
        return $this;
    }

    public function __toString() {
        return "Code: {$this->code}, Montant: {$this->montant}, Type: {$this->type}, Date: {$this->dateHeure}";
    }
}
