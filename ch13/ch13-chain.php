<?php
class QueryBuilder
{
    private array $parts = [];

    public function where(string $condition): static
    {
        $this->parts[] = "WHERE {$condition}";
        return $this;
    }
}