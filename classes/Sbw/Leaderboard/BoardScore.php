<?php declare(strict_types=1);
namespace Sbw\Leaderboard;

/**
 * Persistant DB object for table – board_score
 */
final class BoardScore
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
	public static function getPrimaryKey():string { return 'id'; }
	public static function isPrimaryKeyAutoIncrement():bool { return true; }
	public static function getTableName():string { return '`board_score`'; }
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