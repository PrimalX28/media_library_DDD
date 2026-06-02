<?php

namespace App\Format\Infrastructure\Persistence;

use App\Format\Domain\Repository\FormatRepositoryInterface;
use PDO;
use App\Shared\Infrastructure\Persistence\BaseRepository;

class FormatRepository extends BaseRepository implements FormatRepositoryInterface
{
    protected string $source = 'procedure';
    protected ?string $countProcedure = 'sp_count_formats(:search, :category)';
    protected ?string $listProcedure = 'sp_get_all_formats(?, ?)';
    protected ?string $searchProcedure = 'sp_search_formats';
    protected ?string $findProcedure = 'sp_get_format_by_id(?)';
    
    public function getFormatDropDown(?string $category = null): array
    {
        $stmt = $this->db->prepare('CALL sp_get_formats_by_category(?)');
        $stmt->execute([$category]);
        return $stmt->fetchAll(PDO::FETCH_ASSOC);
    }

    public function getCategoryDropDown(?string $category = null): array
    {
        $stmt = $this->db->prepare('CALL sp_get_formats_by_category(?)');
        $stmt->execute([$category]);
        return $stmt->fetchAll(PDO::FETCH_ASSOC);
    }

    public function getGenresDropDown(?string $category = null): array
    {
        $stmt = $this->db->prepare('CALL sp_get_genres_by_category(?)');
        $stmt->execute([$category]);
        return $stmt->fetchAll(PDO::FETCH_ASSOC);
    }
}
