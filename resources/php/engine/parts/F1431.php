<?php
namespace JoDeveloper\LaravelPdf\Generated\Engine;
final class F1431 {
public static function run($l0, $l1, $l2, $l3, $l4, $l5, $l6, $l7, $l8, $l9) {
global $__bloodpdfEngineTicks;
global $__bloodpdfEngineM, $__bloodpdfEngineN;
$l10 = 0;
$l12 = 0;
$l13 = 0;
$l14 = 0;
$l15 = 0.0;
$l16 = 0;
$l17 = 0;
$l18 = 0.0;
$l19 = 0;
$l20 = 0;
$l21 = 0;
$l22 = 0;
$l23 = 0;
$l10 = 0;
$l11 = (int)(($l1 === 0));
if (($l11)) { goto B16; }
$l10 = ((F265::run($l1, 1, 3253753787)) & 0xFFFFFFFF);
$l12 = ($l1 & 0xFFFFFFFF);
if ((($l12 === 0))) { goto B16; }
namespace\__fill($__bloodpdfEngineM, $l10, 1, $l12);
B16:
$l13 = 0;
$l14 = 0;
while (true) {
if ((++$__bloodpdfEngineTicks & 8191) === 0) namespace\__deadline();
$l12 = ($l13 & 0xFFFFFFFF);
while (true) {
if ((++$__bloodpdfEngineTicks & 8191) === 0) namespace\__deadline();
if ((($l1 === $l13))) { goto B37; }
if ((($l7 === $l13))) { goto B32; }
if (((namespace\__loadI328U((($l6 + $l12) & 0xFFFFFFFF))))) { goto B45; }
if ((!(($l13 ^ \PHP_INT_MIN) < ($l3 ^ \PHP_INT_MIN)))) { goto B33; }
if (((namespace\__loadI328U((($l2 + $l12) & 0xFFFFFFFF))))) { goto B44; }
B45:
$l13 = (\is_int($v64 = $l13 + 1) ? $v64 : namespace\__add64($l13, 1));
$l12 = ($l12 + 1) & 0xFFFFFFFF;
continue 1;
B44:
break;
}
$l13 = (\is_int($v64 = $l13 + 1) ? $v64 : namespace\__add64($l13, 1));
namespace\__storeI328((($l10 + $l12) & 0xFFFFFFFF), 0);
$l14 = 1;
continue 1;
B37:
break;
}
if (((($l14 & 1) === 0))) { goto B30; }
$l15 = $l8 - $l9;
$l16 = 0;
$l8 = 0.0;
while (true) {
if ((++$__bloodpdfEngineTicks & 8191) === 0) namespace\__deadline();
if ((($l16 === 64))) { goto B31; }
$l16 = ($l16 + 1) & 0xFFFFFFFF;
$l9 = 0.0;
$l17 = 0;
$l18 = $l15;
while (true) {
if ((++$__bloodpdfEngineTicks & 8191) === 0) namespace\__deadline();
$l14 = ($l17 & 0xFFFFFFFF);
while (true) {
if ((++$__bloodpdfEngineTicks & 8191) === 0) namespace\__deadline();
$l12 = $l14;
$l13 = $l17;
if ((($l1 === $l13))) { goto B87; }
if ((($l7 === $l13))) { goto B86; }
$l14 = ($l12 + 1) & 0xFFFFFFFF;
$l17 = (\is_int($v64 = $l13 + 1) ? $v64 : namespace\__add64($l13, 1));
if (((namespace\__loadI328U((($l6 + $l12) & 0xFFFFFFFF))))) { continue 1; }
break;
}
if ((((namespace\__loadI328U((($l10 + $l12) & 0xFFFFFFFF))) === 0))) { goto B103; }
$t18 = namespace\__loadF64((($l0 + (($l12 << (3 & 31)) & 0xFFFFFFFF)) & 0xFFFFFFFF));
$l18 = $l18 - $t18;
continue 1;
B103:
if (((($l13 ^ \PHP_INT_MIN) < ($l5 ^ \PHP_INT_MIN)))) { goto B84; }
namespace\f48(1626876893, 78);
namespace\__trap();
B87:
$l8 = 0.0;
if ((($l18 <= (0.0)))) { goto B31; }
if ((($l9 <= (0.0)))) { goto B31; }
if ((($l9 < (1.0)))) { goto B122; }
if ((($l9 != $l9))) { goto B122; }
if ((($l9 != (1.0)))) { goto B121; }
B122:
$l9 = 1.0;
B121:
$l8 = namespace\__fdiv($l18, $l9);
$l19 = 0;
$l13 = 0;
while (true) {
if ((++$__bloodpdfEngineTicks & 8191) === 0) namespace\__deadline();
$l14 = ($l13 & 0xFFFFFFFF);
$l12 = ($l10 + $l14) & 0xFFFFFFFF;
$l20 = ($l14 << (3 & 31)) & 0xFFFFFFFF;
$l14 = ($l4 + $l20) & 0xFFFFFFFF;
$l20 = ($l0 + $l20) & 0xFFFFFFFF;
while (true) {
if ((++$__bloodpdfEngineTicks & 8191) === 0) namespace\__deadline();
if ((($l1 === $l13))) { goto B142; }
if (((namespace\__loadI328U($l12)))) { goto B148; }
if ((!(($l13 ^ \PHP_INT_MIN) < ($l5 ^ \PHP_INT_MIN)))) { goto B85; }
$l9 = (namespace\__loadF64($l14));
if (((((int)(($l9 >= (0.0)))) === 0))) { goto B155; }
if ((($l9 != (0.0)))) { goto B154; }
B155:
$l9 = 0.0;
B154:
$t32 = namespace\__loadF64($l20);
if (((($l8 * $l9) < ($t32 + (-0.0001))))) { goto B147; }
B148:
$l13 = (\is_int($v64 = $l13 + 1) ? $v64 : namespace\__add64($l13, 1));
$l12 = ($l12 + 1) & 0xFFFFFFFF;
$l14 = ($l14 + 8) & 0xFFFFFFFF;
$l20 = ($l20 + 8) & 0xFFFFFFFF;
continue 1;
B147:
break;
}
$l13 = (\is_int($v64 = $l13 + 1) ? $v64 : namespace\__add64($l13, 1));
$l19 = 1;
namespace\__storeI328($l12, 1);
continue 1;
B142:
break;
}
if (($l19 & 1)) { continue 2; }
goto B31;
B86:
namespace\f48(1626876893, 56);
namespace\__trap();
B85:
namespace\f48(1626876893, 122);
namespace\__trap();
B84:
$l8 = (namespace\__loadF64((($l4 + (($l12 << (3 & 31)) & 0xFFFFFFFF)) & 0xFFFFFFFF)));
if (((((int)(($l8 >= (0.0)))) === 0))) { goto B195; }
if ((($l8 != (0.0)))) { goto B194; }
B195:
$l8 = 0.0;
B194:
$l9 = $l9 + $l8;
continue 1;
}
break;
}
B33:
namespace\f48(1626876893, 19);
namespace\__trap();
B32:
namespace\f48(1626876893, 16);
namespace\__trap();
B31:
$l17 = 0;
$l21 = 0;
$l9 = 0.0;
while (true) {
if ((++$__bloodpdfEngineTicks & 8191) === 0) namespace\__deadline();
$l14 = ($l17 & 0xFFFFFFFF);
while (true) {
if ((++$__bloodpdfEngineTicks & 8191) === 0) namespace\__deadline();
$l12 = $l14;
$l13 = $l17;
if ((($l1 === $l13))) { goto B229; }
if ((($l7 === $l13))) { goto B228; }
$l14 = ($l12 + 1) & 0xFFFFFFFF;
$l17 = (\is_int($v64 = $l13 + 1) ? $v64 : namespace\__add64($l13, 1));
if (((namespace\__loadI328U((($l6 + $l12) & 0xFFFFFFFF))))) { continue 1; }
break;
}
if ((((namespace\__loadI328U((($l10 + $l12) & 0xFFFFFFFF))) === 0))) { goto B245; }
$t44 = namespace\__loadF64((($l0 + (($l12 << (3 & 31)) & 0xFFFFFFFF)) & 0xFFFFFFFF));
$l15 = $l15 - $t44;
continue 1;
B245:
if (((($l13 ^ \PHP_INT_MIN) < ($l5 ^ \PHP_INT_MIN)))) { goto B223; }
namespace\f48(1626876893, 184);
namespace\__trap();
B229:
if ((!((1 ^ \PHP_INT_MIN) < ($l21 ^ \PHP_INT_MIN)))) { goto B224; }
if (((((int)(($l9 >= (1.0)))) === 0))) { goto B224; }
if (((((int)(($l15 > (0.0)))) === 0))) { goto B224; }
$l17 = namespace\__sat_s64((F291::run($l15 * (85.33333333333333))));
$l22 = 0;
$l13 = 0;
while (true) {
if ((++$__bloodpdfEngineTicks & 8191) === 0) namespace\__deadline();
$l12 = ($l13 & 0xFFFFFFFF);
while (true) {
if ((++$__bloodpdfEngineTicks & 8191) === 0) namespace\__deadline();
if ((($l1 === $l13))) { goto B30; }
if ((($l7 === $l13))) { goto B227; }
if (((namespace\__loadI328U((($l6 + $l12) & 0xFFFFFFFF))))) { goto B278; }
if ((((namespace\__loadI328U((($l10 + $l12) & 0xFFFFFFFF))) !== 1))) { goto B277; }
B278:
$l13 = (\is_int($v64 = $l13 + 1) ? $v64 : namespace\__add64($l13, 1));
$l12 = ($l12 + 1) & 0xFFFFFFFF;
continue 1;
B277:
break;
}
if ((!(($l13 ^ \PHP_INT_MIN) < ($l5 ^ \PHP_INT_MIN)))) { goto B226; }
$l12 = ($l12 << (3 & 31)) & 0xFFFFFFFF;
$l8 = (namespace\__loadF64((($l4 + $l12) & 0xFFFFFFFF)));
if (((((int)(($l8 >= (0.0)))) === 0))) { goto B295; }
if ((($l8 != (0.0)))) { goto B294; }
B295:
$l8 = 0.0;
B294:
$l3 = $l17;
$l22 = (\is_int($v64 = $l22 + 1) ? $v64 : namespace\__add64($l22, 1));
if ((($l22 === $l21))) { goto B307; }
$l3 = $l17;
if ((($l9 <= $l8))) { goto B307; }
$l3 = namespace\__sat_s64((\floor((namespace\__fdiv(($l8 * ((float)$l17)), $l9)))));
B307:
$l23 = (\is_int($v64 = $l17 - $l3) ? $v64 : namespace\__sub64($l17, $l3));
if (((((int)(($l3 > 0))) !== ((int)(($l23 < $l17)))))) { goto B225; }
$l13 = (\is_int($v64 = $l13 + 1) ? $v64 : namespace\__add64($l13, 1));
$l9 = $l9 - $l8;
$l17 = $l23;
$l8 = ((float)$l3) * (0.01171875);
$l12 = ($l0 + $l12) & 0xFFFFFFFF;
$t63 = namespace\__loadF64($l12);
if (((((int)(($l8 > $t63))) === 0))) { continue 1; }
namespace\__storeF64($l12, $l8);
$l17 = $l23;
continue 1;
}
B228:
namespace\f48(1626876893, 161);
namespace\__trap();
B227:
namespace\f48(1626876893, 224);
namespace\__trap();
B226:
namespace\f48(1626876893, 240);
namespace\__trap();
B225:
namespace\f45(1626876893, 264);
namespace\__trap();
B224:
if (($l11)) { goto B344; }
namespace\f80($l10);
B344:
$l13 = 0;
while (true) {
if ((++$__bloodpdfEngineTicks & 8191) === 0) namespace\__deadline();
if ((($l1 === $l13))) { goto B29; }
if ((($l7 === $l13))) { goto B356; }
if (((namespace\__loadI328U($l6)))) { goto B359; }
if ((!(($l13 ^ \PHP_INT_MIN) < ($l3 ^ \PHP_INT_MIN)))) { goto B351; }
if ((((namespace\__loadI328U($l2)) !== 1))) { goto B359; }
if ((!(($l13 ^ \PHP_INT_MIN) < ($l5 ^ \PHP_INT_MIN)))) { goto B350; }
$l9 = (namespace\__loadF64($l4));
if (((((int)(($l9 >= (0.0)))) === 0))) { goto B371; }
if ((($l9 != (0.0)))) { goto B370; }
B371:
$l9 = 0.0;
B370:
$l9 = (F686::run($l8 * $l9));
$t78 = namespace\__loadF64($l0);
if (((((int)(($l9 > $t78))) === 0))) { goto B359; }
namespace\__storeF64($l0, $l9);
B359:
$l13 = (\is_int($v64 = $l13 + 1) ? $v64 : namespace\__add64($l13, 1));
$l6 = ($l6 + 1) & 0xFFFFFFFF;
$l2 = ($l2 + 1) & 0xFFFFFFFF;
$l4 = ($l4 + 8) & 0xFFFFFFFF;
$l0 = ($l0 + 8) & 0xFFFFFFFF;
continue 1;
B356:
break;
}
namespace\f48(1626876893, 298);
namespace\__trap();
B351:
namespace\f48(1626876893, 301);
namespace\__trap();
B350:
namespace\f48(1626876893, 309);
namespace\__trap();
B223:
$l18 = (namespace\__loadF64((($l4 + (($l12 << (3 & 31)) & 0xFFFFFFFF)) & 0xFFFFFFFF)));
if (((((int)(($l18 >= (0.0)))) === 0))) { goto B407; }
if ((($l18 != (0.0)))) { goto B406; }
B407:
$l18 = 0.0;
B406:
$l21 = (\is_int($v64 = $l21 + 1) ? $v64 : namespace\__add64($l21, 1));
$l9 = $l9 + $l18;
continue 1;
}
B30:
if (($l11)) { goto B29; }
namespace\f80($l10);
B29:
}
}
