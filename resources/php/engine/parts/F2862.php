<?php
namespace JoDeveloper\LaravelPdf\Generated\Engine;
final class F2862 {
public static function run($l0, $l1, $l2, $l3, $l4, $l5, $l6) {
global $__bloodpdfEngineM, $__bloodpdfEngineN;
global $__bloodpdfEngineG0;
$l8 = 0;
$l9 = 0;
$l10 = 0;
$l11 = 0;
$l7 = ($__bloodpdfEngineG0 - 720) & 0xFFFFFFFF;
$__bloodpdfEngineG0 = $l7;
namespace\__fill($__bloodpdfEngineM, ($l7 + 376) & 0xFFFFFFFF, 0, 344);
namespace\__fill($__bloodpdfEngineM, ($l7 + 16) & 0xFFFFFFFF, 0, 352);
namespace\__storeI64($l7 + 8, $l5);
namespace\__storeI64($l7 + 368, $l4);
$l8 = 1;
$l5 = ($l6 << (1 & 63)) & 9007199254740990;
$t0 = $l5;
$t1 = $l5 | 9007199254740992;
$l5 = (($l6 >> 52) & 4095);
$l9 = (int)(($l5 === 0));
$l10 = (($l9) ? $t0 : $t1) | 1;
$l11 = ($l9) ? -1075 : ((\is_int($v64 = $l5 + -1076) ? $v64 : namespace\__add64($l5, -1076)));
$l5 = (F2848::run(($l7 + 368) & 0xFFFFFFFF, 1, 19, $l0, $l1, $l2, $l3, ($l7 + 8) & 0xFFFFFFFF, $l7));
$l4 = (namespace\__loadI64($l7 + 8));
if ((($l4 < 1))) { goto B23; }
$l5 = (F2849::run(($l7 + 368) & 0xFFFFFFFF, 44, $l5, $l4));
namespace\__storeI64($l7 + 16, $l10);
goto B22;
B23:
namespace\__storeI64($l7 + 16, $l10);
if ((($l4 > -1))) { goto B22; }
$l8 = (F2849::run(($l7 + 16) & 0xFFFFFFFF, 44, 1, (\is_int($v64 = 0 - $l4) ? $v64 : namespace\__sub64(0, $l4))));
B22:
$l0 = namespace\__s8_32((F2851::run(($l7 + 368) & 0xFFFFFFFF, 44, $l5, $l4, ($l7 + 16) & 0xFFFFFFFF, $l8, $l11)) & 255);
if (((($l0 >= 0x80000000 ? $l0 - 0x100000000 : $l0) > namespace\__s32(0)))) { goto B40; }
if (((($l6 & 1) === 0))) { goto B39; }
if (($l0)) { goto B39; }
B40:
$l6 = (\is_int($v64 = $l6 + 1) ? $v64 : namespace\__add64($l6, 1));
B39:
$__bloodpdfEngineG0 = ($l7 + 720) & 0xFFFFFFFF;
return $l6;
}
}
