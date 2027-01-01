<?php
namespace JoDeveloper\LaravelPdf\Generated\Engine;
final class F1117 {
public static function run($l0, $l1, $l2, $l3, $l4, $l5, $l6) {
global $__bloodpdfEngineTicks;
global $__bloodpdfEngineG0;
$l9 = 0;
$l10 = 0;
$l7 = ($__bloodpdfEngineG0 - 16) & 0xFFFFFFFF;
$__bloodpdfEngineG0 = $l7;
$l6 = (\is_int($v64 = $l6 + 1) ? $v64 : namespace\__add64($l6, 1));
$l5 = ($l5 + 72) & 0xFFFFFFFF;
$l8 = ($l0 + 8) & 0xFFFFFFFF;
while (true) {
if ((++$__bloodpdfEngineTicks & 8191) === 0) namespace\__deadline();
$l6 = (\is_int($v64 = $l6 + -1) ? $v64 : namespace\__add64($l6, -1));
if (((((int)(($l6 === 0))) === 0))) { goto B13; }
$l5 = 0;
goto B10;
B13:
$l9 = (namespace\__loadI32($l5));
$l10 = ($l5 + 96) & 0xFFFFFFFF;
$l5 = $l10;
if ((($l9 !== $l1))) { continue 1; }
break;
}
$l5 = ($l10 + 4294967128) & 0xFFFFFFFF;
$t3 = namespace\__loadI32($l5 + 76);
$t4 = namespace\__loadI32($l5 + 80);
F1043::run($l7, $l2, $l3, $l4, ((float)$t3) * (0.75), ((float)$t4) * (0.75));
$l4 = (namespace\__loadF64($l7));
$l3 = (namespace\__loadF64($l7 + 8));
namespace\__storeI328((($l0 + 51) & 0xFFFFFFFF), 0);
namespace\__storeI3216($l0 + 49, 0);
namespace\__zero24($l8);
namespace\__storeI32($l0 + 52, $l1);
$l5 = 1;
namespace\__storeI328($l0 + 48, 1);
namespace\__storeF64($l0 + 40, $l3);
namespace\__storeF64($l0 + 32, $l4);
B10:
namespace\__storeI328($l0, $l5);
$__bloodpdfEngineG0 = ($l7 + 16) & 0xFFFFFFFF;
}
}
