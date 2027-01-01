<?php
namespace JoDeveloper\LaravelPdf\Generated\Engine;
final class F77 {
public static function run($l0, $l1, $l2, $l3, $l4, $l5, $l6, $l7, $l8, $l9, $l10, $l11) {
global $__bloodpdfEngineTicks;
global $__bloodpdfEngineG0;
$l14 = 0;
$l15 = 0;
$l16 = 0;
$l17 = 0;
$l18 = 0;
$l19 = 0;
$l20 = 0;
$l21 = 0;
$l22 = 0;
$l23 = 0;
$l24 = 0;
$l25 = 0;
$l26 = 0;
$l27 = 0;
$l28 = 0;
$l29 = 0;
$l30 = 0;
$l12 = ($__bloodpdfEngineG0 - 192) & 0xFFFFFFFF;
$__bloodpdfEngineG0 = $l12;
$l13 = (\is_int($v64 = $l10 - $l9) ? $v64 : namespace\__sub64($l10, $l9));
if (((($l10 ^ \PHP_INT_MIN) < ($l13 ^ \PHP_INT_MIN)))) { goto B25; }
$l14 = 0;
$l15 = 0;
if ((($l13 === 0))) { goto B31; }
namespace\f78($l12, 0, 0, 0, 28, $l13, 0, 3194186665);
$l14 = (namespace\__loadI32($l12));
$l15 = (namespace\__loadI64($l12 + 16));
B31:
namespace\__store24($l12 + 168, $l15, 0, $l14);
$l16 = ($l9 & 0xFFFFFFFF);
$l17 = ($l7 + (($l16 << (2 & 31)) & 0xFFFFFFFF)) & 0xFFFFFFFF;
$l18 = ((($l9 ^ \PHP_INT_MIN) < ($l10 ^ \PHP_INT_MIN))) ? $l10 : $l9;
$l10 = $l18;
$l19 = ((($l8 ^ \PHP_INT_MIN) < ($l9 ^ \PHP_INT_MIN))) ? $l9 : $l8;
$l15 = $l19;
$l20 = 0;
while (true) {
if ((++$__bloodpdfEngineTicks & 8191) === 0) namespace\__deadline();
if ((($l9 === $l10))) { goto B52; }
if ((($l9 === $l15))) { goto B51; }
$l21 = ((($l13 ^ \PHP_INT_MIN) < (33 ^ \PHP_INT_MIN))) ? ((1 << ($l20 & 31)) & 0xFFFFFFFF) : 0;
$l22 = (namespace\__loadI32($l17));
$l23 = (($l22 === 2379)) ? 2375 : ((($l22 === 2380)) ? 2376 : 0);
if ((($l23 === 0))) { goto B61; }
$l24 = (F79::run($l0, 2366));
$l25 = (F79::run($l0, $l23));
if (((($l24 & 65535) === 0))) { goto B61; }
if (((($l25 & 65535) === 0))) { goto B61; }
$l14 = (namespace\f74(($l12 + 168) & 0xFFFFFFFF, 28, 3194186665));
namespace\__storeI32($l14 + 22, 0);
namespace\__storeI3216($l14 + 20, $l24);
namespace\__storeI32($l14 + 16, $l16);
namespace\__storeI32($l14 + 12, $l21);
namespace\__storeI32($l14 + 8, 0);
namespace\__storeI64($l14, 2366);
namespace\__storeI3216($l14 + 26, 0);
$l14 = (namespace\f74(($l12 + 168) & 0xFFFFFFFF, 28, 3194186665));
namespace\__storeI32($l14 + 23, 0);
namespace\__storeI328($l14 + 22, 1);
namespace\__storeI3216($l14 + 20, $l25);
namespace\__storeI32($l14 + 16, $l16);
namespace\__storeI32($l14 + 12, 0);
namespace\__storeI64($l14 + 4, 0);
namespace\__storeI32($l14, $l23);
namespace\__storeI328($l14 + 27, 0);
goto B60;
B61:
$l23 = 0;
$l24 = (F79::run($l0, $l22));
if (((($l22 & 4294967294) === 8204))) { goto B99; }
$l23 = (F80::run($l22));
B99:
$l14 = (namespace\f74(($l12 + 168) & 0xFFFFFFFF, 28, 3194186665));
namespace\__storeI32($l14 + 24, 0);
namespace\__storeI328($l14 + 23, (int)(($l22 === 32)));
namespace\__storeI328($l14 + 22, $l23 & 1);
namespace\__storeI3216($l14 + 20, $l24);
namespace\__storeI32($l14 + 16, $l16);
namespace\__storeI32($l14 + 12, $l21);
namespace\__storeI64($l14 + 4, 0);
namespace\__storeI32($l14, $l22);
B60:
$l10 = (\is_int($v64 = $l10 + -1) ? $v64 : namespace\__add64($l10, -1));
$l15 = (\is_int($v64 = $l15 + -1) ? $v64 : namespace\__add64($l15, -1));
$l17 = ($l17 + 4) & 0xFFFFFFFF;
$l20 = ($l20 + 1) & 0xFFFFFFFF;
continue 1;
}
B52:
$l15 = (namespace\__loadI64($l12 + 176));
if ((($l15 !== 0))) { goto B123; }
if ((((namespace\__loadI64($l12 + 184)) === 0))) { goto B22; }
$l20 = (namespace\__loadI32($l12 + 168));
goto B23;
B123:
$l21 = (int)(($l3 === 0));
if (($l21)) { goto B137; }
namespace\__storeI32($l12 + 164, 1634429038);
namespace\__storeI64($l12 + 156, 7959386064226837356);
F81::run($l0, $l1, $l2, $l3, $l4, $l5, $l6, 1684370994, ($l12 + 156) & 0xFFFFFFFF, 3, 0, ($l12 + 168) & 0xFFFFFFFF);
$l10 = (namespace\__loadI64($l12 + 176));
if (((($l10 ^ \PHP_INT_MIN) < (3 ^ \PHP_INT_MIN)))) { goto B144; }
$l14 = (namespace\__loadI32($l12 + 168));
if ((((namespace\__loadI32($l14)) !== 2352))) { goto B144; }
if ((((namespace\__loadI32((($l14 + 28) & 0xFFFFFFFF))) !== 2381))) { goto B144; }
$l22 = (namespace\__loadI32((($l14 + 56) & 0xFFFFFFFF)));
if ((((($l22 + 4294964971) & 0xFFFFFFFF) < 37))) { goto B157; }
if (((($l22 & 4294967288) !== 2392))) { goto B144; }
B157:
namespace\__storeI328($l14 + 27, 1);
namespace\__storeI32($l12 + 152, 1919969382);
F81::run($l0, $l1, $l2, $l3, $l4, $l5, $l6, 1684370994, ($l12 + 152) & 0xFFFFFFFF, 1, 1, ($l12 + 168) & 0xFFFFFFFF);
$l15 = (namespace\__loadI64($l12 + 176));
if ((($l15 === 0))) { goto B135; }
namespace\__storeI328((namespace\__loadI32($l12 + 168)) + 27, ((($l15 ^ \PHP_INT_MIN) < ($l10 ^ \PHP_INT_MIN))) ? 9 : 0);
B144:
namespace\__storeI64($l12 + 144, 7092174795091702374);
F81::run($l0, $l1, $l2, $l3, $l4, $l5, $l6, 1684370994, ($l12 + 144) & 0xFFFFFFFF, 2, 0, ($l12 + 168) & 0xFFFFFFFF);
$l26 = (namespace\__loadI64($l12 + 176));
$l22 = (namespace\__loadI32($l12 + 168));
$l14 = ((((namespace\__mul32((($l26 & 0xFFFFFFFF)), 28)) + $l22) & 0xFFFFFFFF) + 4294967268) & 0xFFFFFFFF;
$l10 = $l26;
while (true) {
if ((++$__bloodpdfEngineTicks & 8191) === 0) namespace\__deadline();
if ((($l10 === 0))) { goto B183; }
$l15 = (\is_int($v64 = $l10 + -1) ? $v64 : namespace\__add64($l10, -1));
if ((((namespace\__loadI328U((($l14 + 27) & 0xFFFFFFFF))) === 9))) { goto B190; }
$l17 = (namespace\__loadI32($l14));
if ((((($l17 + 4294964971) & 0xFFFFFFFF) < 37))) { goto B189; }
if (((($l17 & 4294967288) === 2392))) { goto B189; }
B190:
$l14 = ($l14 + 4294967268) & 0xFFFFFFFF;
$l10 = $l15;
continue 1;
B189:
break;
}
if ((($l15 === 0))) { goto B183; }
$l15 = 0;
$l27 = 1;
while (true) {
if ((++$__bloodpdfEngineTicks & 8191) === 0) namespace\__deadline();
if ((($l10 === $l27))) { goto B211; }
$l14 = 1;
if ((!namespace\__ltu64(((\is_int($v64 = $l15 + 2) ? $v64 : namespace\__add64($l15, 2))), $l26))) { goto B217; }
if ((((namespace\__loadI32((($l22 + 28) & 0xFFFFFFFF))) !== 2381))) { goto B217; }
$l14 = (int)(((namespace\__loadI32((($l22 + 56) & 0xFFFFFFFF))) !== 8204));
B217:
if ((($l15 === $l26))) { goto B136; }
$t52 = $l14 ^ 1;
$l14 = ($l22 + 27) & 0xFFFFFFFF;
$t53 = namespace\__loadI328U($l14);
if (($t52 | ((int)(($t53 === 9))))) { goto B228; }
if (((((namespace\__loadI32($l22)) & 4294967294) === 8204))) { goto B228; }
namespace\__storeI328($l14, 2);
B228:
$l15 = (\is_int($v64 = $l15 + 1) ? $v64 : namespace\__add64($l15, 1));
$l27 = (\is_int($v64 = $l27 + 1) ? $v64 : namespace\__add64($l27, 1));
$l22 = ($l22 + 28) & 0xFFFFFFFF;
continue 1;
}
B211:
namespace\__storeI32($l12 + 140, 1751215206);
F81::run($l0, $l1, $l2, $l3, $l4, $l5, $l6, 1684370994, ($l12 + 140) & 0xFFFFFFFF, 1, 2, ($l12 + 168) & 0xFFFFFFFF);
B183:
namespace\__storeI32($l12 + 136, 1667916660);
F81::run($l0, $l1, $l2, $l3, $l4, $l5, $l6, 1684370994, ($l12 + 136) & 0xFFFFFFFF, 1, 0, ($l12 + 168) & 0xFFFFFFFF);
$l15 = (namespace\__loadI64($l12 + 176));
B137:
$l20 = (namespace\__loadI32($l12 + 168));
$l17 = ($l20 + 4294967268) & 0xFFFFFFFF;
$l26 = 0;
$l10 = 0;
while (true) {
if ((++$__bloodpdfEngineTicks & 8191) === 0) namespace\__deadline();
$l27 = ((($l15 ^ \PHP_INT_MIN) < ($l10 ^ \PHP_INT_MIN))) ? $l10 : $l15;
$l14 = ($l17 + (namespace\__mul32((($l10 & 0xFFFFFFFF)), 28))) & 0xFFFFFFFF;
while (true) {
if ((++$__bloodpdfEngineTicks & 8191) === 0) namespace\__deadline();
if ((($l15 === $l10))) { goto B263; }
if ((($l27 === $l10))) { goto B258; }
$l10 = (\is_int($v64 = $l10 + 1) ? $v64 : namespace\__add64($l10, 1));
$l14 = ($l14 + 28) & 0xFFFFFFFF;
if (((F82::run((namespace\__loadI32($l14)))) & 1)) { continue 1; }
break;
}
$l27 = (namespace\__loadI64($l14));
$l28 = (namespace\__loadI64($l14 + 8));
$l29 = (namespace\__loadI64($l14 + 16));
$l22 = ($l20 + (namespace\__mul32((($l26 & 0xFFFFFFFF)), 28))) & 0xFFFFFFFF;
namespace\__storeI32($l22 + 24, (namespace\__loadI32($l14 + 24)));
namespace\__storeI64($l22 + 16, $l29);
namespace\__storeI64($l22 + 8, $l28);
namespace\__storeI64($l22, $l27);
$l26 = (\is_int($v64 = $l26 + 1) ? $v64 : namespace\__add64($l26, 1));
continue 1;
B263:
break;
}
$l10 = $l15;
if ((!(($l26 ^ \PHP_INT_MIN) < ($l15 ^ \PHP_INT_MIN)))) { goto B296; }
namespace\__storeI64($l12 + 176, $l26);
$l10 = $l26;
B296:
$l26 = ((($l15 ^ \PHP_INT_MIN) < ($l26 ^ \PHP_INT_MIN))) ? $l15 : $l26;
$l15 = 0;
$l22 = $l20;
while (true) {
if ((++$__bloodpdfEngineTicks & 8191) === 0) namespace\__deadline();
if ((($l26 === $l15))) { goto B305; }
if ((((namespace\__loadI32($l22)) === 2367))) { goto B310; }
$l22 = ($l22 + 28) & 0xFFFFFFFF;
$l15 = (\is_int($v64 = $l15 + 1) ? $v64 : namespace\__add64($l15, 1));
continue 1;
B310:
break;
}
if ((($l15 === 0))) { goto B305; }
$l14 = ($l22 + 4294967268) & 0xFFFFFFFF;
$l15 = (\is_int($v64 = 0 - $l15) ? $v64 : namespace\__sub64(0, $l15));
namespace\__storeI32($l12 + 128, (namespace\__loadI32($l22 + 24)));
namespace\__storeI64($l12 + 120, (namespace\__loadI64($l22 + 16)));
namespace\__storeI64($l12 + 112, (namespace\__loadI64($l22 + 8)));
namespace\__storeI64($l12 + 104, (namespace\__loadI64($l22)));
while (true) {
if ((++$__bloodpdfEngineTicks & 8191) === 0) namespace\__deadline();
if ((($l15 === 0))) { goto B332; }
$t78 = namespace\__loadI64($l14);
namespace\__storeI64((($l14 + 28) & 0xFFFFFFFF), $t78);
$t79 = namespace\__loadI64($l14 + 8);
namespace\__storeI64((($l14 + 36) & 0xFFFFFFFF), $t79);
$t80 = namespace\__loadI64($l14 + 16);
namespace\__storeI64((($l14 + 44) & 0xFFFFFFFF), $t80);
$t81 = namespace\__loadI32($l14 + 24);
namespace\__storeI32((($l14 + 52) & 0xFFFFFFFF), $t81);
$l15 = (\is_int($v64 = $l15 + 1) ? $v64 : namespace\__add64($l15, 1));
$l14 = ($l14 + 4294967268) & 0xFFFFFFFF;
continue 1;
}
B332:
namespace\__storeI32($l20 + 24, (namespace\__loadI32($l12 + 128)));
namespace\__storeI64($l20 + 16, (namespace\__loadI64($l12 + 120)));
namespace\__storeI64($l20 + 8, (namespace\__loadI64($l12 + 112)));
namespace\__storeI64($l20, (namespace\__loadI64($l12 + 104)));
B305:
$l22 = ($l20 + 27) & 0xFFFFFFFF;
$l27 = 0;
while (true) {
if ((++$__bloodpdfEngineTicks & 8191) === 0) namespace\__deadline();
$l14 = $l22;
$l15 = $l27;
if ((($l26 === $l15))) { goto B361; }
$l22 = ($l14 + 28) & 0xFFFFFFFF;
$l27 = (\is_int($v64 = $l15 + 1) ? $v64 : namespace\__add64($l15, 1));
if ((((namespace\__loadI328U($l14)) !== 9))) { continue 1; }
break;
}
$l17 = ($l14 + 4294967269) & 0xFFFFFFFF;
$l14 = ($l22 + 4294967241) & 0xFFFFFFFF;
$l22 = ($l20 + (namespace\__mul32((($l26 & 0xFFFFFFFF)), 28))) & 0xFFFFFFFF;
$l26 = $l10;
while (true) {
if ((++$__bloodpdfEngineTicks & 8191) === 0) namespace\__deadline();
if ((!(($l27 ^ \PHP_INT_MIN) < ($l26 ^ \PHP_INT_MIN)))) { goto B361; }
$l26 = (\is_int($v64 = $l26 + -1) ? $v64 : namespace\__add64($l26, -1));
$l22 = ($l22 + 4294967268) & 0xFFFFFFFF;
if ((((((namespace\__loadI32($l22)) + 4294964991) & 0xFFFFFFFF) < 3))) { continue 1; }
break;
}
namespace\__storeI32($l12 + 96, (namespace\__loadI32($l17 + 24)));
namespace\__storeI64($l12 + 88, (namespace\__loadI64($l17 + 16)));
namespace\__storeI64($l12 + 80, (namespace\__loadI64($l17 + 8)));
namespace\__storeI64($l12 + 72, (namespace\__loadI64($l17)));
while (true) {
if ((++$__bloodpdfEngineTicks & 8191) === 0) namespace\__deadline();
if ((!(($l15 ^ \PHP_INT_MIN) < ($l26 ^ \PHP_INT_MIN)))) { goto B398; }
$l17 = ($l14 + 28) & 0xFFFFFFFF;
namespace\__storeI64($l14, (namespace\__loadI64($l17)));
namespace\__storeI64($l14 + 8, (namespace\__loadI64((($l14 + 36) & 0xFFFFFFFF))));
namespace\__storeI64($l14 + 16, (namespace\__loadI64((($l14 + 44) & 0xFFFFFFFF))));
namespace\__storeI32($l14 + 24, (namespace\__loadI32((($l14 + 52) & 0xFFFFFFFF))));
$l15 = (\is_int($v64 = $l15 + 1) ? $v64 : namespace\__add64($l15, 1));
$l14 = $l17;
continue 1;
}
B398:
namespace\__storeI32($l22 + 24, (namespace\__loadI32($l12 + 96)));
namespace\__storeI64($l22 + 16, (namespace\__loadI64($l12 + 88)));
namespace\__storeI64($l22 + 8, (namespace\__loadI64($l12 + 80)));
namespace\__storeI64($l22, (namespace\__loadI64($l12 + 72)));
B361:
if (($l21)) { goto B426; }
namespace\__storeI64($l12 + 64, 8102948193490990963);
namespace\__storeI64($l12 + 56, 7017301407576515955);
F81::run($l0, $l1, $l2, $l3, $l4, $l5, $l6, 1684370994, ($l12 + 56) & 0xFFFFFFFF, 4, 0, ($l12 + 168) & 0xFFFFFFFF);
$l10 = (namespace\__loadI64($l12 + 176));
$l20 = (namespace\__loadI32($l12 + 168));
B426:
F83::run($l0, $l1, $l2, $l5, $l6, $l20, $l10);
$l14 = ($l20 + 20) & 0xFFFFFFFF;
$l15 = -1;
while (true) {
if ((++$__bloodpdfEngineTicks & 8191) === 0) namespace\__deadline();
$l15 = (\is_int($v64 = $l15 + 1) ? $v64 : namespace\__add64($l15, 1));
if ((($l10 === $l15))) { goto B440; }
$l22 = (namespace\__loadI3216U($l14));
$l14 = ($l14 + 28) & 0xFFFFFFFF;
if (($l22)) { continue 1; }
goto B24;
}
B440:
if ((((32 ^ \PHP_INT_MIN) < ($l13 ^ \PHP_INT_MIN)))) { goto B24; }
$l17 = ($l7 + (($l16 << (2 & 31)) & 0xFFFFFFFF)) & 0xFFFFFFFF;
$l14 = 0;
$l0 = 0;
$l22 = 0;
while (true) {
if ((++$__bloodpdfEngineTicks & 8191) === 0) namespace\__deadline();
if ((($l9 === $l18))) { goto B462; }
if ((($l14 >= 32))) { goto B460; }
if ((($l9 === $l19))) { goto B461; }
$l21 = (1 << ($l14 & 31)) & 0xFFFFFFFF;
$l23 = (F82::run((namespace\__loadI32($l17)))) & 1;
$l22 = (($l23) ? 0 : $l21) | $l22;
$l0 = (($l23) ? $l21 : 0) | $l0;
$l18 = (\is_int($v64 = $l18 + -1) ? $v64 : namespace\__add64($l18, -1));
$l14 = ($l14 + 1) & 0xFFFFFFFF;
$l19 = (\is_int($v64 = $l19 + -1) ? $v64 : namespace\__add64($l19, -1));
$l17 = ($l17 + 4) & 0xFFFFFFFF;
continue 1;
}
B462:
$l30 = $l22 | $l0;
$l13 = 0;
$l1 = 0;
$l27 = 0;
$l16 = 0;
while (true) {
if ((++$__bloodpdfEngineTicks & 8191) === 0) namespace\__deadline();
$l26 = $l27;
$l15 = $l13;
$l21 = 0;
$l25 = 0;
while (true) {
if ((++$__bloodpdfEngineTicks & 8191) === 0) namespace\__deadline();
$l14 = namespace\__mul32((($l15 & 0xFFFFFFFF)), 28);
while (true) {
if ((++$__bloodpdfEngineTicks & 8191) === 0) namespace\__deadline();
if ((($l10 === $l15))) { goto B501; }
$l17 = ($l20 + $l14) & 0xFFFFFFFF;
$l23 = ($l17 + 12) & 0xFFFFFFFF;
$l24 = (namespace\__loadI32($l23));
namespace\__storeI32($l23, 0);
$l13 = (\is_int($v64 = $l15 + 1) ? $v64 : namespace\__add64($l15, 1));
$l23 = $l24 & $l22;
if (($l21 & 1)) { goto B500; }
if (($l23)) { goto B515; }
$l21 = 0;
namespace\__storeI32($l17, 0);
namespace\__storeI328((($l17 + 25) & 0xFFFFFFFF), 1);
$l15 = (\is_int($v64 = $l15 + 1) ? $v64 : namespace\__add64($l15, 1));
$l14 = ($l14 + 28) & 0xFFFFFFFF;
continue 1;
B515:
break;
}
$l27 = $l15;
$l25 = $l23;
goto B499;
B501:
$l14 = $l30 & ($l16 ^ 4294967295);
if ((($l14 === 0))) { goto B24; }
if ((($l1 === 0))) { goto B534; }
F84::run($l7, $l8, $l9, $l20, $l10, $l26, $l14 | $l1);
goto B24;
B534:
if ((($l10 === 0))) { goto B24; }
F84::run($l7, $l8, $l9, $l20, $l10, 0, $l14);
goto B24;
B500:
namespace\__storeI32($l17, 0);
namespace\__storeI328((($l17 + 25) & 0xFFFFFFFF), 1);
$l25 = $l23 | $l25;
B499:
$l17 = $l25 | $l16;
$l14 = (31 - (namespace\__clz32($l17))) & 0xFFFFFFFF;
if ((($l14 >= 32))) { goto B495; }
$l23 = (($l14 > 30)) ? 4294967295 : ((((2 << ($l14 & 31)) & 0xFFFFFFFF) + 4294967295) & 0xFFFFFFFF);
if ((((($l23 ^ $l17) & $l22) === 0))) { goto B553; }
$l21 = 1;
$l15 = $l13;
if ((($l13 !== $l10))) { continue 1; }
B553:
break;
}
$l17 = $l16 ^ 4294967295;
if ((($l13 !== $l10))) { goto B566; }
$l1 = $l25 | ($l30 & $l17);
goto B565;
B566:
$l24 = (($l14 > 31)) ? $l14 : 31;
$l17 = (($l0 & $l17) & $l23) | $l25;
while (true) {
if ((++$__bloodpdfEngineTicks & 8191) === 0) namespace\__deadline();
$l1 = $l17;
if ((($l24 === $l14))) { goto B565; }
$l21 = (2 << ($l14 & 31)) & 0xFFFFFFFF;
$l17 = $l21 | $l1;
$l14 = ($l14 + 1) & 0xFFFFFFFF;
if (($l21 & $l0)) { continue 1; }
break;
}
B565:
F84::run($l7, $l8, $l9, $l20, $l10, $l27, $l1);
$l16 = $l1 | $l16;
continue 1;
B495:
break;
}
namespace\f45(1080052549, 118);
namespace\__trap();
B461:
namespace\f48(1080052549, 17);
namespace\__trap();
B460:
F47::run(1080052549, 9);
namespace\__trap();
B258:
namespace\f48(1597093332, 416);
namespace\__trap();
B136:
namespace\f48(1597093332, 344);
namespace\__trap();
B135:
namespace\f48(1597093332, 224);
namespace\__trap();
B51:
namespace\f48(1597093332, 16);
namespace\__trap();
B25:
namespace\f45(1597093332, 2);
namespace\__trap();
B24:
$l14 = $l20;
while (true) {
if ((++$__bloodpdfEngineTicks & 8191) === 0) namespace\__deadline();
if ((($l10 === 0))) { goto B618; }
namespace\__storeI32($l12 + 48, (namespace\__loadI32($l14 + 24)));
namespace\__storeI64($l12 + 40, (namespace\__loadI64($l14 + 16)));
namespace\__storeI64($l12 + 32, (namespace\__loadI64($l14 + 8)));
namespace\__storeI64($l12 + 24, (namespace\__loadI64($l14)));
$l22 = (namespace\f74($l11, 28, 3194186665));
namespace\__storeI32($l22 + 24, (namespace\__loadI32($l12 + 48)));
namespace\__storeI64($l22 + 16, (namespace\__loadI64($l12 + 40)));
namespace\__storeI64($l22 + 8, (namespace\__loadI64($l12 + 32)));
namespace\__storeI64($l22, (namespace\__loadI64($l12 + 24)));
$l10 = (\is_int($v64 = $l10 + -1) ? $v64 : namespace\__add64($l10, -1));
$l14 = ($l14 + 28) & 0xFFFFFFFF;
continue 1;
}
B618:
if ((((namespace\__loadI64($l12 + 184)) === 0))) { goto B22; }
B23:
namespace\f85($l20);
B22:
$__bloodpdfEngineG0 = ($l12 + 192) & 0xFFFFFFFF;
}
}
