<?php

namespace App\Entity;

use Symfony\Component\Validator\Constraints as Assert;
use Symfony\Component\Validator\Context\ExecutionContextInterface;
use App\Repository\BookingRepository;
use Doctrine\ORM\Mapping as ORM;

#[ORM\Entity(repositoryClass: BookingRepository::class)]
class Booking
{
    #[ORM\Id]
    #[ORM\GeneratedValue]
    #[ORM\Column]
    private ?int $id = null;

    #[ORM\Column(length: 255)]
    private ?string $pickupLocation = null;

    #[ORM\Column(length: 255)]
    private ?string $dropoffLocation = null;

    #[ORM\Column]
    private ?\DateTime $pickupDate = null;

    #[ORM\Column]
    private ?\DateTime $returnDate = null;

    #[ORM\ManyToOne(inversedBy: 'bookings')]
    #[ORM\JoinColumn(nullable: true)]
    private ?CarInventory $car = null;

    #[ORM\ManyToOne(inversedBy: 'Bookings')]
    private ?User $user = null;

   #[ORM\Column(type: 'time')]
    private ?\DateTime $pickupTime = null;

   #[ORM\Column(type: 'time')]
    private ?\DateTime $returnTime = null;

    public function getId(): ?int
    {
        return $this->id;
    }

    public function getPickupLocation(): ?string
    {
        return $this->pickupLocation;
    }

    public function setPickupLocation(string $pickupLocation): static
    {
        $this->pickupLocation = $pickupLocation;

        return $this;
    }

    public function getDropoffLocation(): ?string
    {
        return $this->dropoffLocation;
    }

    public function setDropoffLocation(string $dropoffLocation): static
    {
        $this->dropoffLocation = $dropoffLocation;

        return $this;
    }

    public function getPickupDate(): ?\DateTime
    {
        return $this->pickupDate;
    }

    public function setPickupDate(\DateTime $pickupDate): static
    {
        $this->pickupDate = $pickupDate;

        return $this;
    }

    public function getReturnDate(): ?\DateTime
    {
        return $this->returnDate;
    }

    public function setReturnDate(\DateTime $returnDate): static
    {
        $this->returnDate = $returnDate;

        return $this;
    }

    public function getCar(): ?CarInventory
    {
        return $this->car;
    }

    public function setCar(?CarInventory $car): static
    {
        $this->car = $car;

        return $this;
    }

    public function getUser(): ?User
    {
        return $this->user;
    }

    public function setUser(?User $user): static
    {
        $this->user = $user;

        return $this;
    }

    public function getPickupTime(): ?\DateTime
    {
        return $this->pickupTime;
    }

    public function setPickupTime(\DateTime $pickupTime): static
    {
        $this->pickupTime = $pickupTime;

        return $this;
    }

    public function getReturnTime(): ?\DateTime
    {
        return $this->returnTime;
    }

    public function setReturnTime(\DateTime $returnTime): static
    {
        $this->returnTime = $returnTime;

        return $this;
    }

        /**
     * @Assert\Callback
     */
    public function validateBooking(ExecutionContextInterface $context, $payload)
    {
        if ($this->pickupDate && $this->returnDate && $this->pickupTime && $this->returnTime) {

            $today = new \DateTime('today');

            // 1️⃣ Cannot book pickup in the past
            if ($this->pickupDate < $today) {
                $context->buildViolation('Pickup date cannot be in the past.')
                    ->atPath('pickupDate')
                    ->addViolation();
            }

            // 2️⃣ Return date cannot be before pickup date
            if ($this->returnDate < $this->pickupDate) {
                $context->buildViolation('Return date cannot be before pickup date.')
                    ->atPath('returnDate')
                    ->addViolation();
            }

            // 3️⃣ If same day, return time cannot be before pickup time
            if ($this->returnDate == $this->pickupDate && $this->returnTime < $this->pickupTime) {
                $context->buildViolation('Return time cannot be before pickup time on the same day.')
                    ->atPath('returnTime')
                    ->addViolation();
            }
        }
    }


}
