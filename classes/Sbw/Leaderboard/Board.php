<?php declare(strict_types=1);
namespace Sbw\Leaderboard;

/**
 * Persistant DB object for table – board
 */
final class Board
	extends \Kingsoft\Persist\Base
	implements \Kingsoft\Persist\IPersist
{
	use \Kingsoft\Persist\Db\DBPersistTrait;

	protected ?string    $board_id = null;
	protected ?string    $board_name = null;

	// Persist functions
	public static function getPrimaryKey():string { return 'board_id'; }
	public static function isPrimaryKeyAutoIncrement():bool { return false; }
	public static function nextPrimaryKey():string { return "board-" . bin2hex(random_bytes(12)); }
	public static function getTableName():string { return '`board`'; }
	public static function getFields():array {
		return [
			'board_id'           => ['string', 36 ], 		//	char(36)
			'board_name'         => ['string', 255 ], 		//	varchar(255)
		];
	}
}