<?php
namespace JoDeveloper\LaravelPdf\Generated\Engine;
final class F505 {
public static function run($l0, $l1, $l2, $l3, $l4, $l5, $l6, $l7) {
global $__bloodpdfEngineTicks;
global $__bloodpdfEngineM, $__bloodpdfEngineN;
global $__bloodpdfEngineG0;
$l10 = 0;
$l11 = 0;
$l12 = 0;
$l13 = 0;
$l14 = 0;
$l15 = 0;
$l16 = 0;
$l17 = 0;
$l18 = 0;
$l8 = ($__bloodpdfEngineG0 - 240) & 0xFFFFFFFF;
$__bloodpdfEngineG0 = $l8;
$l9 = (namespace\__loadI64($l0 + 2920));
$t1 = namespace\__loadI64($l0 + 2912);
if (((((($l9 < -6917529027641081856)) ? (((($l9 >> 56) & 255)) & 31) : $t1) !== 0))) { goto B21; }
$l9 = (namespace\__loadI64($l0 + 2944));
$t4 = namespace\__loadI64($l0 + 2936);
if (((((($l9 < -6917529027641081856)) ? (((($l9 >> 56) & 255)) & 31) : $t4) === 0))) { goto B20; }
B21:
namespace\__zero24($l8 + 192);
$t6 = namespace\__loadF64($l1 + 464);
$t7 = namespace\__loadF64($l0 + 3048);
if ((($t6 != $t7))) { goto B37; }
$t9 = namespace\__loadF64($l1 + 472);
$t10 = namespace\__loadF64($l0 + 3056);
if ((($t9 != $t10))) { goto B37; }
$t12 = namespace\__loadF64($l1 + 480);
$t13 = namespace\__loadF64($l0 + 3064);
if ((($t12 != $t13))) { goto B37; }
$t15 = namespace\__loadF64($l1 + 496);
$t16 = namespace\__loadF64($l0 + 3072);
if ((($t15 == $t16))) { goto B36; }
B37:
F328::run($l0, $l1, $l5, 0, ($l8 + 192) & 0xFFFFFFFF);
B36:
$t18 = namespace\__loadI64($l0 + 3008);
$l10 = $l3;
if ((($t18 === $l10))) { goto B57; }
if (($l3)) { goto B63; }
$l9 = 0;
$l1 = 0;
goto B62;
B63:
namespace\f78(($l8 + 24) & 0xFFFFFFFF, 0, 0, 0, 8, $l10, 0, 2475381079);
$l1 = (namespace\__loadI32($l8 + 24));
$l9 = (namespace\__loadI64($l8 + 40));
B62:
$l11 = ($l0 + 3000) & 0xFFFFFFFF;
if ((((namespace\__loadI64($l0 + 3016)) === 0))) { goto B77; }
namespace\f85((namespace\__loadI6432U($l11)));
B77:
namespace\__storeI64($l0 + 3016, $l9);
$l12 = 0;
namespace\__storeI64($l0 + 3008, 0);
namespace\__storeI32($l0 + 3004, 0);
namespace\__storeI32($l0 + 3000, $l1);
namespace\__storeI64($l8 + 168, 0);
namespace\__storeI64($l8 + 176, 0);
namespace\__storeI64($l8 + 184, 0);
$l9 = (namespace\__loadI64($l0 + 2704));
$t27 = namespace\__loadI64($l0 + 2696);
$l13 = (($l9 < -6917529027641081856)) ? (((($l9 >> 56) & 255)) & 31) : $t27;
$l14 = ($l0 + 2688) & 0xFFFFFFFF;
$l9 = 0;
while (true) {
if ((++$__bloodpdfEngineTicks & 8191) === 0) namespace\__deadline();
if ((($l10 === $l9))) { goto B98; }
$l9 = (\is_int($v64 = $l9 + 1) ? $v64 : namespace\__add64($l9, 1));
F713::run(($l8 + 168) & 0xFFFFFFFF, $l9);
$l15 = (\is_int($v64 = $l13 + $l12) ? $v64 : namespace\__add64($l13, $l12));
if (((($l15 ^ \PHP_INT_MIN) < ($l13 ^ \PHP_INT_MIN)))) { goto B19; }
$l16 = (namespace\__loadI64($l8 + 176));
$l12 = (\is_int($v64 = $l16 - $l12) ? $v64 : namespace\__sub64($l16, $l12));
if (((($l16 ^ \PHP_INT_MIN) < ($l12 ^ \PHP_INT_MIN)))) { goto B18; }
$l1 = (namespace\f74($l11, 8, 2475381079));
namespace\__storeI6432($l1 + 4, $l12);
namespace\__storeI6432($l1, $l15);
$l12 = $l16;
continue 1;
}
B98:
F709::run($l8, ($l8 + 168) & 0xFFFFFFFF);
namespace\__storeI32($l8 + 52, 0);
$l9 = (namespace\__loadI64($l8 + 16));
namespace\__storeI64($l8 + 64, $l9);
$l12 = (namespace\__loadI64($l8 + 8));
namespace\__storeI64($l8 + 56, $l12);
$l1 = (namespace\__loadI32($l8));
namespace\__storeI32($l8 + 48, $l1);
$l16 = (namespace\__loadI64($l0 + 2704));
$t37 = namespace\__loadI64($l0 + 2696);
if ((((int)(($l16 !== (PHP_INT_MIN)))) & ((int)((($l16 | $t37) !== 0))))) { goto B132; }
if ((namespace\__ltu64(-6917529027641081857, $l9))) { goto B132; }
namespace\__store24($l0 + 2688, $l9, $l12, $l1);
goto B57;
B132:
$l11 = (int)(($l9 < -6917529027641081856));
F515::run($l14, ($l11) ? (($l8 + 48) & 0xFFFFFFFF) : $l1, ($l11) ? (((($l9 >> 56) & 255)) & 31) : $l12, 2475381079);
if ((($l9 < 1))) { goto B57; }
if ((((namespace\__loadI64($l8 + 64)) < 1))) { goto B57; }
namespace\f64(($l8 + 48) & 0xFFFFFFFF);
B57:
$l9 = (namespace\__loadI64($l0 + 2984));
$l1 = 4;
while (true) {
if ((++$__bloodpdfEngineTicks & 8191) === 0) namespace\__deadline();
if ((($l9 === 0))) { goto B158; }
$l17 = ((namespace\__loadI32($l0 + 2976)) + $l1) & 0xFFFFFFFF;
$l14 = ((namespace\__loadI328U($l17)) & 1) ? $l3 : $l2;
$l11 = ($l14 + 4294967295) & 0xFFFFFFFF;
if ((($l11 > $l14))) { goto B17; }
$t48 = namespace\__loadI64($l0 + 3008);
if ((!(($l11 ^ \PHP_INT_MIN) < ($t48 ^ \PHP_INT_MIN)))) { goto B16; }
$l12 = (namespace\__loadI64($l0 + 2648));
$l14 = (namespace\__loadI32((($l17 + 4294967292) & 0xFFFFFFFF)));
if ((!(($l14 ^ \PHP_INT_MIN) < ($l12 ^ \PHP_INT_MIN)))) { goto B15; }
$l11 = ((namespace\__loadI32($l0 + 3000)) + (($l11 << (3 & 31)) & 0xFFFFFFFF)) & 0xFFFFFFFF;
$l17 = (namespace\__loadI32($l11 + 4));
$l18 = (namespace\__loadI32($l11));
$l11 = (namespace\__loadI32($l0 + 2640));
if ((((namespace\__loadI64($l0 + 2656)) !== 0))) { goto B187; }
namespace\__store24($l8 + 216, 0, $l12, $l11);
F728::run(($l8 + 216) & 0xFFFFFFFF, $l12, $l12, 2475381079);
$l11 = (namespace\__loadI32($l8 + 216));
$l12 = (namespace\__loadI64($l8 + 224));
namespace\__store24($l0 + 2640, (namespace\__loadI64($l8 + 232)), $l12, $l11);
B187:
$l14 = (($l14 * 28) & 0xFFFFFFFF);
namespace\__storeI32((((($l11 + $l14) & 0xFFFFFFFF) + 12) & 0xFFFFFFFF), $l18);
namespace\__storeI32((((((namespace\__loadI32($l0 + 2640)) + $l14) & 0xFFFFFFFF) + 16) & 0xFFFFFFFF), $l17);
$l9 = (\is_int($v64 = $l9 + -1) ? $v64 : namespace\__add64($l9, -1));
$l1 = ($l1 + 8) & 0xFFFFFFFF;
continue 1;
}
B158:
namespace\__fill($__bloodpdfEngineM, ($l8 + 72) & 0xFFFFFFFF, 0, 80);
namespace\__storeI64($l8 + 160, 4194304);
namespace\__storeI64($l8 + 152, 32);
$l1 = ($l2 + 4294967295) & 0xFFFFFFFF;
if ((($l1 > $l2))) { goto B14; }
F292::run($l0, $l4, $l5, ($l8 + 72) & 0xFFFFFFFF, $l1, $l6, $l7, ($l8 + 192) & 0xFFFFFFFF);
F317::run(($l8 + 72) & 0xFFFFFFFF);
$t64 = namespace\__loadI32($l8 + 192);
$t65 = namespace\__loadI64($l8 + 200);
$t66 = namespace\__loadI64($l8 + 208);
namespace\f325($t64, $t65, $t66);
B20:
$__bloodpdfEngineG0 = ($l8 + 240) & 0xFFFFFFFF;
return;
B19:
namespace\f45(1237690539, 86);
namespace\__trap();
B18:
namespace\f45(1237690539, 90);
namespace\__trap();
B17:
namespace\f45(1237690539, 122);
namespace\__trap();
B16:
namespace\f48(1237690539, 118);
namespace\__trap();
B15:
namespace\f48(1237690539, 126);
namespace\__trap();
B14:
namespace\f45(1237690539, 153);
namespace\__trap();
}
}
