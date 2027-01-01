<?php
namespace JoDeveloper\LaravelPdf\Generated\Engine;
final class F152 {
public static function run($l0, $l1, $l2, $l3) {
global $__bloodpdfEngineG0;
$l4 = ($__bloodpdfEngineG0 - 3136) & 0xFFFFFFFF;
$__bloodpdfEngineG0 = $l4;
$l0 = ($l0 + 472) & 0xFFFFFFFF;
F544::run(($l4 + 8) & 0xFFFFFFFF, $l0, $l1);
if (((($l2 & 1) === 0))) { goto B6; }
namespace\__storeI64($l4 + 2759, 0);
namespace\__storeI64($l4 + 2752, 0);
namespace\__storeI64($l4 + 1768, 0);
namespace\__storeI64($l4 + 1776, 0);
namespace\__storeI328($l4 + 1784, 1);
namespace\__storeI3216($l4 + 822, 0);
namespace\__storeI3216($l4 + 816, 0);
namespace\__storeI32($l4 + 812, 0);
namespace\__storeI32($l4 + 800, 0);
namespace\__storeI64($l4 + 792, 0);
namespace\__storeI64($l4 + 768, 0);
B6:
if (((($l3 & 1) === 0))) { goto B21; }
namespace\__storeI64($l4 + 2727, 0);
namespace\__storeI64($l4 + 2720, 0);
namespace\__storeI64($l4 + 1720, 0);
namespace\__storeI64($l4 + 1728, 0);
namespace\__storeI328($l4 + 1736, 1);
namespace\__storeI32($l4 + 818, 0);
namespace\__storeI64($l4 + 804, 0);
namespace\__storeI64($l4 + 776, 0);
namespace\__storeI64($l4 + 784, 0);
B21:
$l0 = (F140::run($l0, ($l4 + 8) & 0xFFFFFFFF));
$__bloodpdfEngineG0 = ($l4 + 3136) & 0xFFFFFFFF;
return $l0;
}
}
