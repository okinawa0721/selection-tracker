<?php

namespace App\Enums;

enum ApplicationStatus: string 
{
    case Draft = 'draft';
    case Applied = 'applied';
    case Screening = 'screening';
    case Interview = 'interview';
    case Offer = 'offer';
    case Rejected = 'rejected';
    case Withdrawn = 'withdrawn';

    public function label(): string 
    {
        return match ($this) {
            self::Draft => '下書き',
            self::Applied =>'応募済み',
            self::Screening => '書類選考',
            self::Interview => '面接中',
            self::Offer => '内定',
            self::Rejected => '見送り',
            self::Withdrawn => '辞退',
        };
    }

    /**
     * @return list<self>
     */
    public function allowedTransitions(): array
    {
        return match($this){
            self::Draft => [self::Applied, self::Withdrawn],
            self::Applied => [self::Screening, self::Interview, self::Rejected,self::Withdrawn],
            self::Screening => [self::Interview,self::Offer,self::Rejected, self::Withdrawn],
            self::Interview => [self::Interview,self::Offer,self::Rejected,self::Withdrawn],
            self::Offer =>[self::Withdrawn],
            self::Rejected, self::Withdrawn => [],
        };

    }

    public function canTransitionTo(self $next): bool
    {
        return in_array($next, $this->allowedTransitions(),true);
    }


}
