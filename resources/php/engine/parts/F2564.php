<?php
namespace JoDeveloper\LaravelPdf\Generated\Engine;
final class F2564 {
public static function run($l0) {
global $__bloodpdfEngineG0;
$l1 = ($__bloodpdfEngineG0 - 32) & 0xFFFFFFFF;
$__bloodpdfEngineG0 = $l1;
$l2 = 0;
namespace\__storeI64($l1 + 24, 0);
namespace\__storeI64($l1 + 16, 1866);
namespace\__storeI32($l1 + 8, 1070359);
namespace\__storeI32($l1 + 12, 0);
$l0 = (namespace\f63(($l1 + 8) & 0xFFFFFFFF, $l0));
if (((($l0 >= 0x80000000 ? $l0 - 0x100000000 : $l0) < namespace\__s32(0)))) { goto B10; }
if ((($l0 >= 322))) { goto B9; }
$l2 = ((namespace\__loadI6416U((((($l0 << (1 & 31)) & 0xFFFFFFFF) + 1249280) & 0xFFFFFFFF))) << (32 & 63)) | 1;
B10:
$__bloodpdfEngineG0 = ($l1 + 32) & 0xFFFFFFFF;
$s0 = $l2;
return $s0;
B9:
namespace\f48(174685116, 12);
namespace\__trap();
}
}
