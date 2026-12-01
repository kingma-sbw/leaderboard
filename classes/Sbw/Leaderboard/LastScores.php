<?php declare(strict_types=1);
namespace Sbw\Leaderboard;

/**
 * Persistant DB object for table – last_scores
 *
 * WARNING: This table/view has no primary key defined.
 * Limited functionality: Cannot use thaw(), update(), delete(), or freeze() for existing records.
 * Only read operations (findAll, find, findFirst, findNext) are supported.
 * For tables: Consider adding a primary key to the schema.
 * For views: Use only for read-only operations.
 */
final class LastScores
	extends \Kingsoft\Persist\Base
	implements \Kingsoft\Persist\IPersist
{
	use \Kingsoft\Persist\Db\DBPersistTrait;

	protected ?int       $id = null;
	protected ?string    $board_id = null;
	protected ?string    $leader_name = null;
	protected ?int       $score = null;
	protected ?\DateTime $date = null;

	// Persist functions
	public static function getPrimaryKey():string { return 'id'; } // set by hand: persist-db 2.14.2 rejects '' (view has no PK)
	public static function isPrimaryKeyAutoIncrement():bool { return false; }
	public static function getTableName():string { return '`last_scores`'; }
	public static function getFields():array {
		return [
			'id'                 => ['int', 10 ], 		//	int(10) unsigned
			'board_id'           => ['string', 36 ], 		//	char(36)
			'leader_name'        => ['string', 255 ], 		//	varchar(255)
			'score'              => ['int', 11 ], 		//	int(11)
			'date'               => ['\DateTime', 0 ], 		//	datetime
		];
	}
}