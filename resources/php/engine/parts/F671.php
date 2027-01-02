<?php
namespace JoDeveloper\LaravelPdf\Generated\Engine;
final class F671 {
public static function run($l0, $l1, $l2, $l3, $l4) {
global $__bloodpdfEngineTicks;
global $__bloodpdfEngineG0;
$l9 = 0;
$l10 = 0;
$l11 = 0;
$l12 = 0;
$l13 = 0.0;
$l14 = 0;
$l15 = 0;
$l16 = 0.0;
$l17 = 0;
$l5 = ($__bloodpdfEngineG0 - 288) & 0xFFFFFFFF;
$__bloodpdfEngineG0 = $l5;
$l6 = (namespace\__loadI32($l1 + 92));
$l7 = $l6;
$l8 = 0;
if ((($l6 === 4294967295))) { goto B18; }
$t2 = namespace\__loadI64($l0 + 2848);
if ((!(($l7 ^ \PHP_INT_MIN) < ($t2 ^ \PHP_INT_MIN)))) { goto B18; }
$l8 = (int)(((namespace\__loadI64((((((namespace\__loadI32($l0 + 2840)) + ((($l6 * 696) & 0xFFFFFFFF))) & 0xFFFFFFFF) + 248) & 0xFFFFFFFF))) !== 0));
B18:
$l9 = (namespace\__loadI3216U($l1 + 104));
if (($l8)) { goto B35; }
if (((($l9 & 65535) === 0))) { goto B34; }
B35:
$l10 = $l9 & 65535;
$l11 = ($l0 + 1944) & 0xFFFFFFFF;
$l12 = (namespace\__loadI32($l0 + 3448));
$t10 = F611::run($l0);
$l2 = $l2 + $t10;
$t11 = F443::run($l0);
$t12 = namespace\__loadF64($l1 + 8);
$l13 = ($l3 + $t11) - $t12;
$l14 = (namespace\__loadI32($l1 + 100));
$l15 = $l14;
while (true) {
if ((++$__bloodpdfEngineTicks & 8191) === 0) namespace\__deadline();
if ((($l10 === 0))) { goto B53; }
F694::run($l11, $l15, $l2, $l13);
$l10 = (\is_int($v64 = $l10 + -1) ? $v64 : namespace\__add64($l10, -1));
$l15 = (\is_int($v64 = $l15 + 1) ? $v64 : namespace\__add64($l15, 1));
continue 1;
}
B53:
$l11 = (namespace\__loadI32($l0 + 2840));
$l10 = (namespace\__loadI64($l0 + 2848));
F446::run(($l5 + 232) & 0xFFFFFFFF, $l1, ($l0 + 2192) & 0xFFFFFFFF, (($l10 === 0)) ? 1299584 : $l11, $l10);
$l13 = (namespace\__loadF64($l1));
$l16 = (F443::run($l0));
namespace\__storeI64($l5 + 88, 0);
namespace\__storeF64($l5 + 64, $l2 + $l13);
namespace\__storeI64($l5 + 8, 0);
namespace\__storeI64($l5 + 16, 0);
namespace\__storeI64($l5 + 24, 0);
namespace\__storeF64($l5 + 80, (namespace\__loadF64($l1 + 16)));
namespace\__storeF64($l5 + 72, $l3 + $l16);
$t20 = namespace\__loadI32($l1 + 84);
F141::run(($l5 + 120) & 0xFFFFFFFF, 14, ($l5 + 64) & 0xFFFFFFFF, $t20, 0, $l14, $l9, ($l5 + 8) & 0xFFFFFFFF);
$l9 = ($l0 + 2840) & 0xFFFFFFFF;
if ((($l8 === 0))) { goto B84; }
if ((!(($l7 ^ \PHP_INT_MIN) < ($l10 ^ \PHP_INT_MIN)))) { goto B33; }
if ((((namespace\__loadI64($l0 + 2856)) !== 0))) { goto B89; }
namespace\__store24($l5 + 264, 0, $l10, $l11);
namespace\f144(($l5 + 264) & 0xFFFFFFFF, $l10, $l10, 3179835185);
$l11 = (namespace\__loadI32($l5 + 264));
$l10 = (namespace\__loadI64($l5 + 272));
namespace\__store24($l0 + 2840, (namespace\__loadI64($l5 + 280)), $l10, $l11);
B89:
$l11 = ($l11 + ((($l6 * 696) & 0xFFFFFFFF))) & 0xFFFFFFFF;
$l10 = (namespace\__loadI64($l11 + 240));
namespace\__storeI64($l11 + 240, 0);
$l15 = (namespace\__loadI64($l11 + 248));
namespace\__storeI64($l11 + 248, 0);
$l17 = (namespace\__loadI64($l11 + 256));
namespace\__storeI64($l11 + 256, 0);
namespace\__storeI64($l5 + 112, $l17);
namespace\__storeI64($l5 + 104, $l15);
namespace\__storeI64($l5 + 96, $l10);
$l13 = (namespace\__loadF64($l5 + 232));
$l16 = (F443::run($l0));
namespace\__storeI64($l5 + 56, 0);
namespace\__storeF64($l5 + 32, $l2 + $l13);
namespace\__storeF64($l5 + 48, (namespace\__loadF64($l5 + 248)));
namespace\__storeF64($l5 + 40, $l4 + ($l3 + $l16));
$t34 = namespace\__loadI32($l0 + 2320);
$t35 = namespace\__loadI64($l0 + 2328);
F142::run(($l5 + 120) & 0xFFFFFFFF, ($l5 + 32) & 0xFFFFFFFF, $t34, $t35, $l9);
$l15 = (F143::run(($l5 + 120) & 0xFFFFFFFF, $l9));
$l10 = (namespace\__loadI64($l0 + 2848));
if ((!(($l15 ^ \PHP_INT_MIN) < ($l10 ^ \PHP_INT_MIN)))) { goto B32; }
$l11 = (namespace\__loadI32($l0 + 2840));
if ((((namespace\__loadI64($l0 + 2856)) !== 0))) { goto B141; }
namespace\__store24($l5 + 264, 0, $l10, $l11);
namespace\f144(($l5 + 264) & 0xFFFFFFFF, $l10, $l10, 3179835185);
$l11 = (namespace\__loadI32($l5 + 264));
$l10 = (namespace\__loadI64($l5 + 272));
namespace\__store24($l0 + 2840, (namespace\__loadI64($l5 + 280)), $l10, $l11);
B141:
$l1 = ($l11 + (namespace\__mul32((($l15 & 0xFFFFFFFF)), 696))) & 0xFFFFFFFF;
$t45 = namespace\__loadI32($l1 + 240);
$t46 = namespace\__loadI64($l1 + 248);
$t47 = namespace\__loadI64($l1 + 256);
F300::run($t45, $t46, $t47);
namespace\__storeI64($l1 + 256, (namespace\__loadI64($l5 + 112)));
namespace\__storeI64($l1 + 248, (namespace\__loadI64($l5 + 104)));
namespace\__storeI64($l1 + 240, (namespace\__loadI64($l5 + 96)));
B84:
if ((($l6 === 4294967295))) { goto B172; }
if ((!(($l7 ^ \PHP_INT_MIN) < ($l10 ^ \PHP_INT_MIN)))) { goto B172; }
if ((((namespace\__loadI32((($l11 + ((($l6 * 696) & 0xFFFFFFFF))) & 0xFFFFFFFF) + 656)) === 2294967296))) { goto B172; }
$l10 = (F143::run(($l5 + 120) & 0xFFFFFFFF, $l9));
$l15 = (namespace\__loadI64($l0 + 2848));
if ((!(($l7 ^ \PHP_INT_MIN) < ($l15 ^ \PHP_INT_MIN)))) { goto B31; }
if ((!(($l10 ^ \PHP_INT_MIN) < ($l15 ^ \PHP_INT_MIN)))) { goto B30; }
$l11 = (namespace\__loadI32($l0 + 2840));
$l1 = (namespace\__loadI32((($l11 + ((($l6 * 696) & 0xFFFFFFFF))) & 0xFFFFFFFF) + 656));
if ((((namespace\__loadI64($l0 + 2856)) !== 0))) { goto B192; }
namespace\__store24($l5 + 264, 0, $l15, $l11);
namespace\f144(($l5 + 264) & 0xFFFFFFFF, $l15, $l15, 3179835185);
$l11 = (namespace\__loadI32($l5 + 264));
$l15 = (namespace\__loadI64($l5 + 272));
namespace\__store24($l0 + 2840, (namespace\__loadI64($l5 + 280)), $l15, $l11);
B192:
namespace\__storeI32((($l11 + (namespace\__mul32((($l10 & 0xFFFFFFFF)), 696))) & 0xFFFFFFFF) + 656, $l1);
B172:
F614::run($l0, $l12, ($l5 + 120) & 0xFFFFFFFF);
B34:
$__bloodpdfEngineG0 = ($l5 + 288) & 0xFFFFFFFF;
return;
B33:
namespace\f48(1589917592, 118);
namespace\__trap();
B32:
namespace\f48(1589917592, 145);
namespace\__trap();
B31:
namespace\f48(1589917592, 188);
namespace\__trap();
B30:
namespace\f48(1589917592, 182);
namespace\__trap();
}
}
