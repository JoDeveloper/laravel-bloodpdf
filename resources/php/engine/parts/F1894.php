<?php
namespace JoDeveloper\LaravelPdf\Generated\Engine;
final class F1894 {
public static function run($l0, $l1, $l2) {
global $__bloodpdfEngineTicks;
global $__bloodpdfEngineG0;
$l4 = 0;
$l5 = 0;
$l6 = 0;
$l7 = 0;
$l8 = 0;
$l9 = 0;
$l10 = 0;
$l11 = 0;
$l3 = ($__bloodpdfEngineG0 - 336) & 0xFFFFFFFF;
$__bloodpdfEngineG0 = $l3;
$t0 = namespace\__loadI64($l2 + 1424);
if ((!(($l1 ^ \PHP_INT_MIN) < ($t0 ^ \PHP_INT_MIN)))) { goto B18; }
$t2 = namespace\__loadI64($l2 + 264);
$l1 = (namespace\__loadI32((((namespace\__loadI32($l2 + 1416)) + (($l1 << (2 & 31)) & 0xFFFFFFFF)) & 0xFFFFFFFF)));
if ((!(($l1 ^ \PHP_INT_MIN) < ($t2 ^ \PHP_INT_MIN)))) { goto B17; }
$l2 = (int)(((namespace\__loadI328U((((((namespace\__loadI32($l2 + 256)) + ((($l1 * 3128) & 0xFFFFFFFF))) & 0xFFFFFFFF) + 3035) & 0xFFFFFFFF))) === 20));
goto B13;
B18:
F1895::run(($l3 + 280) & 0xFFFFFFFF, $l0, $l1, 1234056);
if (((namespace\__loadI328U($l3 + 280)))) { goto B16; }
goto B15;
B17:
namespace\f48(1789992039, 12);
namespace\__trap();
B16:
namespace\__storeI64($l3 + 328, (namespace\__loadI64($l3 + 304)));
namespace\__storeI64($l3 + 320, (namespace\__loadI64($l3 + 296)));
namespace\__storeI64($l3 + 312, (namespace\__loadI64($l3 + 288)));
namespace\f65(($l3 + 80) & 0xFFFFFFFF, ($l3 + 312) & 0xFFFFFFFF);
$l4 = (namespace\__loadI64($l3 + 96));
namespace\__storeI64($l3 + 216, $l4);
namespace\__storeI64($l3 + 208, (namespace\__loadI64($l3 + 88)));
namespace\__storeI64($l3 + 200, (namespace\__loadI64($l3 + 80)));
if ((((namespace\__loadI64($l3 + 328)) < 1))) { goto B56; }
namespace\f64(($l3 + 312) & 0xFFFFFFFF);
B56:
F1744::run(($l3 + 56) & 0xFFFFFFFF, ($l3 + 200) & 0xFFFFFFFF);
$l2 = 0;
namespace\__storeI32($l3 + 156, 0);
$l5 = (namespace\__loadI64($l3 + 72));
namespace\__storeI64($l3 + 168, $l5);
$l6 = (namespace\__loadI64($l3 + 64));
namespace\__storeI64($l3 + 160, $l6);
$l7 = (namespace\__loadI32($l3 + 56));
namespace\__storeI32($l3 + 152, $l7);
if ((($l4 < 1))) { goto B74; }
namespace\f64(($l3 + 200) & 0xFFFFFFFF);
B74:
$l8 = (int)(($l5 < -6917529027641081856));
if ((((($l8) ? (((($l5 >> 56) & 255)) & 31) : $l6) !== 4))) { goto B79; }
$l2 = (int)(((namespace\__loadI32((($l8) ? (($l3 + 152) & 0xFFFFFFFF) : $l7))) === 1701736302));
B79:
if ((($l5 < 1))) { goto B86; }
namespace\f64(($l3 + 152) & 0xFFFFFFFF);
B86:
if (($l2)) { goto B14; }
B15:
F1895::run(($l3 + 224) & 0xFFFFFFFF, $l0, $l1, 1247592);
if ((((namespace\__loadI328U($l3 + 224)) === 0))) { goto B95; }
namespace\__storeI64($l3 + 272, (namespace\__loadI64($l3 + 248)));
namespace\__storeI64($l3 + 264, (namespace\__loadI64($l3 + 240)));
namespace\__storeI64($l3 + 256, (namespace\__loadI64($l3 + 232)));
F1896::run(($l3 + 128) & 0xFFFFFFFF, ($l3 + 256) & 0xFFFFFFFF);
if ((((namespace\__loadI64($l3 + 272)) < 1))) { goto B106; }
namespace\f64(($l3 + 256) & 0xFFFFFFFF);
B106:
$l9 = (namespace\__loadI64($l3 + 144));
$l10 = (namespace\__loadI64($l3 + 136));
$l5 = $l10;
$l8 = (namespace\__loadI32($l3 + 128));
$l2 = $l8;
while (true) {
if ((++$__bloodpdfEngineTicks & 8191) === 0) namespace\__deadline();
if ((($l5 === 0))) { goto B120; }
$l4 = (namespace\__loadI64((($l2 + 16) & 0xFFFFFFFF)));
$t38 = namespace\__loadI64((($l2 + 8) & 0xFFFFFFFF));
$l1 = (int)(($l4 < -6917529027641081856));
if ((((($l1) ? (((($l4 >> 56) & 255)) & 31) : $t38) !== 7))) { goto B126; }
$t40 = namespace\__loadI32($l2);
if (((namespace\f21(($l1) ? $l2 : $t40, 1050086, 7)))) { goto B126; }
namespace\f65(($l3 + 32) & 0xFFFFFFFF, ($l2 + 24) & 0xFFFFFFFF);
$l6 = (namespace\__loadI64($l3 + 48));
namespace\__storeI64($l3 + 192, $l6);
namespace\__storeI64($l3 + 184, (namespace\__loadI64($l3 + 40)));
namespace\__storeI64($l3 + 176, (namespace\__loadI64($l3 + 32)));
F1744::run(($l3 + 8) & 0xFFFFFFFF, ($l3 + 176) & 0xFFFFFFFF);
namespace\__storeI32($l3 + 108, 0);
$l4 = (namespace\__loadI64($l3 + 24));
namespace\__storeI64($l3 + 120, $l4);
$l11 = (namespace\__loadI64($l3 + 16));
namespace\__storeI64($l3 + 112, $l11);
$l0 = (namespace\__loadI32($l3 + 8));
namespace\__storeI32($l3 + 104, $l0);
if ((($l6 < 1))) { goto B156; }
namespace\f64(($l3 + 176) & 0xFFFFFFFF);
B156:
$l1 = 0;
$l7 = (int)(($l4 < -6917529027641081856));
if ((((($l7) ? (((($l4 >> 56) & 255)) & 31) : $l11) !== 4))) { goto B162; }
$l1 = (int)(((namespace\__loadI32((($l7) ? (($l3 + 104) & 0xFFFFFFFF) : $l0))) === 1701736302));
B162:
if ((($l4 < 1))) { goto B169; }
namespace\f64(($l3 + 104) & 0xFFFFFFFF);
B169:
if (($l1)) { goto B125; }
B126:
$l5 = (\is_int($v64 = $l5 + -1) ? $v64 : namespace\__add64($l5, -1));
$l2 = ($l2 + 48) & 0xFFFFFFFF;
continue 1;
B125:
break;
}
F323::run($l8, $l10, $l9);
goto B14;
B120:
F323::run($l8, $l10, $l9);
B95:
$l2 = 0;
goto B13;
B14:
$l2 = 1;
B13:
$__bloodpdfEngineG0 = ($l3 + 336) & 0xFFFFFFFF;
return $l2;
}
}
