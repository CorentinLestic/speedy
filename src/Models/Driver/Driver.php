<?php

declare(strict_types=1);

namespace Src\Models\Driver;

use Src\Models\Enum\Certification;

class Driver
{
    public function __construct(
        private string $employeeId,
        private string $name,
        private array $certifications = [],
    ) {}

    public function getName(): string
    {
        return $this->name;
    }

    public function getEmployeeId(): string
    {
        return $this->employeeId;
    }

    /**
     * @return Certification[]
     */
    
    public function getCertifications(): array
    {
        return $this->certifications;
    }

    public function hasCertification(Certification $certification): bool
    {
        return in_array($certification, $this->certifications, true);
    }
}