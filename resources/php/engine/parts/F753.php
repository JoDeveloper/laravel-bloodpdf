<?php
namespace JoDeveloper\LaravelPdf\Generated\Engine;
final class F753 {
public static function run($l0, $l1, $l2, $l3, $l4) {
global $__bloodpdfEngineTicks;
global $__bloodpdfEngineM, $__bloodpdfEngineN;
global $__bloodpdfEngineG0;
$l6 = 0;
$l7 = 0;
$l8 = 0;
$l9 = 0;
$l10 = 0;
$l11 = 0;
$l12 = 0;
$l13 = 0.0;
$l14 = 0.0;
$l15 = 0.0;
$l16 = 0.0;
$l5 = ($__bloodpdfEngineG0 - 144) & 0xFFFFFFFF;
$__bloodpdfEngineG0 = $l5;
if ((($l3 >= 256))) { goto B17; }
$l6 = (namespace\__loadI32($l1 + 96));
if ((($l6 === 4294967295))) { goto B20; }
$l7 = (namespace\__loadI64($l0 + 2352));
if ((!(($l6 ^ \PHP_INT_MIN) < ($l7 ^ \PHP_INT_MIN)))) { goto B16; }
$l8 = (namespace\__loadI32($l0 + 2344));
$l9 = ($l8 + ((($l6 * 88) & 0xFFFFFFFF))) & 0xFFFFFFFF;
$l10 = (namespace\__loadI32($l9 + 84));
$l9 = (namespace\__loadI32($l9 + 80));
if ((($l9 === 4294967295))) { goto B34; }
if ((($l10 !== 4294967295))) { goto B34; }
F597::run(($l5 + 8) & 0xFFFFFFFF, ($l0 + 2560) & 0xFFFFFFFF, $l9);
$l11 = (namespace\__loadI64($l5 + 8));
$l10 = ((($l11 & 255) === 0)) ? 4294967295 : ((((($l11 >> 32) & 4294967295)) & 0xFFFFFFFF));
if ((((namespace\__loadI64($l0 + 2360)) !== 0))) { goto B45; }
namespace\__store24($l5 + 120, 0, $l7, $l8);
F754::run(($l5 + 120) & 0xFFFFFFFF, $l7, $l7, 3275936365);
$l8 = (namespace\__loadI32($l5 + 120));
$l7 = (namespace\__loadI64($l5 + 128));
namespace\__store24($l0 + 2344, (namespace\__loadI64($l5 + 136)), $l7, $l8);
B45:
namespace\__storeI32((($l8 + ((($l6 * 88) & 0xFFFFFFFF))) & 0xFFFFFFFF) + 84, $l10);
B34:
$l7 = (namespace\__loadI64($l0 + 2696));
if ((!(($l10 ^ \PHP_INT_MIN) < ($l7 ^ \PHP_INT_MIN)))) { goto B20; }
$l8 = (namespace\__loadI32($l0 + 2688));
$l9 = ($l8 + ((($l10 * 104) & 0xFFFFFFFF))) & 0xFFFFFFFF;
if (((namespace\__loadI32($l9 + 88)))) { goto B20; }
$l12 = ($l0 + 2192) & 0xFFFFFFFF;
$t21 = namespace\__loadI32($l0 + 2840);
$l11 = (namespace\__loadI64($l0 + 2848));
F755::run(($l5 + 88) & 0xFFFFFFFF, $l1, ($l0 + 1328) & 0xFFFFFFFF, $l12, ($l0 + 1944) & 0xFFFFFFFF, (($l11 === 0)) ? 1299584 : $t21, $l11, $l2, $l3);
$t23 = namespace\__loadI32($l0 + 1584);
$t24 = namespace\__loadI64($l0 + 1592);
F756::run(($l5 + 24) & 0xFFFFFFFF, $l1, ($l5 + 88) & 0xFFFFFFFF, $t23, $t24, $l12);
if ((((namespace\__loadI32($l9 + 92)) !== $l6))) { goto B84; }
namespace\__storeF64($l5 + 40, (namespace\__loadF64($l9 + 16)));
namespace\__storeF64($l5 + 32, (namespace\__loadF64($l9 + 8)));
namespace\__storeF64($l5 + 24, (namespace\__loadF64($l9)));
$t30 = namespace\__loadF64($l9 + 24);
$t31 = namespace\__loadF64($l5 + 48);
namespace\__storeF64($l5 + 48, $t30 + $t31);
$l13 = (namespace\__loadF64($l9 + 40));
$l14 = (namespace\__loadF64($l9 + 56));
$l15 = (namespace\__loadF64($l9 + 48));
$l16 = (namespace\__loadF64($l5 + 72));
if ((($l15 > $l16))) { goto B101; }
if ((($l16 != $l16))) { goto B101; }
if ((($l15 == $l16))) { goto B110; }
$l15 = $l16;
goto B101;
B110:
$l15 = \unpack('e', \pack('q', ((\unpack('q', \pack('e', $l16))[1]) & (\unpack('q', \pack('e', $l15))[1]))))[1];
B101:
namespace\__storeF64($l5 + 72, $l15);
$t39 = namespace\__loadF64($l5 + 80);
$l16 = $l13 + $t39;
if ((($l14 > $l16))) { goto B119; }
if ((($l16 != $l16))) { goto B119; }
if ((($l14 == $l16))) { goto B126; }
$l14 = $l16;
goto B119;
B126:
$l14 = \unpack('e', \pack('q', ((\unpack('q', \pack('e', $l16))[1]) & (\unpack('q', \pack('e', $l14))[1]))))[1];
B119:
namespace\__storeF64($l5 + 80, $l14);
$t43 = namespace\__loadF64($l5 + 64);
namespace\__storeF64($l5 + 64, $l13 + $t43);
B84:
$l9 = $l4 & 1;
if ((((namespace\__loadI64($l0 + 2704)) !== 0))) { goto B139; }
namespace\__store24($l5 + 120, 0, $l7, $l8);
F757::run(($l5 + 120) & 0xFFFFFFFF, $l7, $l7, 3275936365);
$l8 = (namespace\__loadI32($l5 + 120));
$l7 = (namespace\__loadI64($l5 + 128));
namespace\__store24($l0 + 2688, (namespace\__loadI64($l5 + 136)), $l7, $l8);
B139:
$l10 = ($l8 + ((($l10 * 104) & 0xFFFFFFFF))) & 0xFFFFFFFF;
namespace\__storeI32($l10 + 92, $l6);
namespace\__storeI328($l10 + 96, $l9);
namespace\__copy($__bloodpdfEngineM, $l10, ($l5 + 24) & 0xFFFFFFFF, 64);
B20:
$l6 = ($l3 + 1) & 0xFFFFFFFF;
$l7 = (namespace\__loadI64($l1 + 40));
$l3 = 0;
while (true) {
if ((++$__bloodpdfEngineTicks & 8191) === 0) namespace\__deadline();
if ((($l7 === 0))) { goto B17; }
$t51 = namespace\__loadI32($l1 + 32);
F753::run($l0, ($t51 + $l3) & 0xFFFFFFFF, $l2, $l6, $l4);
$l7 = (\is_int($v64 = $l7 + -1) ? $v64 : namespace\__add64($l7, -1));
$l3 = ($l3 + 112) & 0xFFFFFFFF;
continue 1;
}
B17:
$__bloodpdfEngineG0 = ($l5 + 144) & 0xFFFFFFFF;
return;
B16:
namespace\f48(1637968182, 19);
namespace\__trap();
}
}
