<?php
namespace JoDeveloper\LaravelPdf\Generated\Engine;
final class F148 {
public static function run($l0, $l1, $l2, $l3) {
global $__bloodpdfEngineG0;
$l4 = ($__bloodpdfEngineG0 - 3152) & 0xFFFFFFFF;
$__bloodpdfEngineG0 = $l4;
$t0 = namespace\__loadI32($l0 + 728);
$t1 = namespace\__loadI64($l0 + 736);
F554::run($l4, $t0, $t1, $l1);
if (((($l2 & 1) === 0))) { goto B7; }
namespace\__storeI64($l4 + 2775, 0);
namespace\__storeI64($l4 + 2768, 0);
namespace\__storeI64($l4 + 1784, 0);
namespace\__storeI64($l4 + 1792, 0);
namespace\__storeI328($l4 + 1800, 1);
namespace\__storeI3216($l4 + 814, 0);
namespace\__storeI3216($l4 + 808, 0);
namespace\__storeI32($l4 + 804, 0);
namespace\__storeI32($l4 + 792, 0);
namespace\__storeI64($l4 + 784, 0);
namespace\__storeI64($l4 + 760, 0);
B7:
if (((($l3 & 1) === 0))) { goto B22; }
namespace\__storeI64($l4 + 2743, 0);
namespace\__storeI64($l4 + 2736, 0);
namespace\__storeI64($l4 + 1736, 0);
namespace\__storeI64($l4 + 1744, 0);
namespace\__storeI328($l4 + 1752, 1);
namespace\__storeI32($l4 + 810, 0);
namespace\__storeI64($l4 + 796, 0);
namespace\__storeI64($l4 + 768, 0);
namespace\__storeI64($l4 + 776, 0);
B22:
$l0 = (F134::run(($l0 + 472) & 0xFFFFFFFF, $l4));
$__bloodpdfEngineG0 = ($l4 + 3152) & 0xFFFFFFFF;
return $l0;
}
}
