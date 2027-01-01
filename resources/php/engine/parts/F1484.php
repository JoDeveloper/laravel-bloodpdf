<?php
namespace JoDeveloper\LaravelPdf\Generated\Engine;
final class F1484 {
public static function run($l0, $l1, $l2, $l3, $l4, $l5, $l6, $l7) {
global $__bloodpdfEngineTicks;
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
$l19 = 0;
$l20 = 0;
$l21 = 0;
$l22 = 0;
$l23 = 0;
$l24 = 0;
$l25 = 0;
$l8 = ($__bloodpdfEngineG0 - 192) & 0xFFFFFFFF;
$__bloodpdfEngineG0 = $l8;
$l9 = 0;
namespace\__zero24($l8 + 144);
while (true) {
if ((++$__bloodpdfEngineTicks & 8191) === 0) namespace\__deadline();
if ((($l9 === $l2))) { goto B28; }
$l10 = ($l1 + (namespace\__mul32((($l9 & 0xFFFFFFFF)), 24))) & 0xFFFFFFFF;
$l11 = (namespace\__loadI64($l10 + 8));
$l12 = 0;
while (true) {
if ((++$__bloodpdfEngineTicks & 8191) === 0) namespace\__deadline();
if ((($l12 === $l11))) { goto B27; }
$t3 = namespace\__loadI32($l10);
namespace\f65($l8, ($t3 + (namespace\__mul32((($l12 & 0xFFFFFFFF)), 24))) & 0xFFFFFFFF);
$l13 = (namespace\__loadI64($l8 + 16));
namespace\__storeI64($l8 + 136, $l13);
$l14 = (namespace\__loadI64($l8 + 8));
namespace\__storeI64($l8 + 128, $l14);
namespace\__storeI32($l8 + 124, (namespace\__loadI32($l8 + 4)));
$l15 = (namespace\__loadI32($l8));
namespace\__storeI32($l8 + 120, $l15);
$l16 = (int)(($l13 < -6917529027641081856));
$l17 = ($l16) ? (((($l13 >> 56) & 255)) & 31) : $l14;
$l18 = ($l17 & 0xFFFFFFFF);
$l19 = (\is_int($v64 = $l12 + 1) ? $v64 : namespace\__add64($l12, 1));
if ((((1 ^ \PHP_INT_MIN) < ($l17 ^ \PHP_INT_MIN)))) { goto B58; }
$t9 = $l18;
if ($t9 === 0) { goto B57; } elseif ($t9 === 1) { goto B61; } else { goto B57; }
B61:
if ((((namespace\__loadI328U((($l16) ? (($l8 + 120) & 0xFFFFFFFF) : $l15))) === 46))) { goto B57; }
B58:
if (((((namespace\f66(($l8 + 120) & 0xFFFFFFFF, 1244424)) & 1) === 0))) { goto B56; }
B57:
$l12 = $l19;
if ((($l13 < 1))) { continue 1; }
namespace\f64(($l8 + 120) & 0xFFFFFFFF);
$l12 = $l19;
continue 1;
B56:
$l20 = ($l16) ? (($l8 + 120) & 0xFFFFFFFF) : $l15;
$l15 = (namespace\__loadI32($l8 + 144));
$l13 = (namespace\__loadI64($l8 + 152));
while (true) {
if ((++$__bloodpdfEngineTicks & 8191) === 0) namespace\__deadline();
if ((($l13 === 0))) { goto B85; }
$l14 = (namespace\__loadI64((($l15 + 16) & 0xFFFFFFFF)));
$t19 = namespace\__loadI64((($l15 + 8) & 0xFFFFFFFF));
$l16 = (int)(($l14 < -6917529027641081856));
if ((((($l16) ? (((($l14 >> 56) & 255)) & 31) : $t19) !== $l17))) { goto B91; }
$t21 = namespace\__loadI32($l15);
if ((((namespace\f21(($l16) ? $l15 : $t21, $l20, $l18)) === 0))) { goto B90; }
B91:
$l13 = (\is_int($v64 = $l13 + -1) ? $v64 : namespace\__add64($l13, -1));
$l15 = ($l15 + 56) & 0xFFFFFFFF;
continue 1;
B90:
break;
}
$l13 = (namespace\__loadI64($l15 + 24));
$l14 = (namespace\__loadI64($l15 + 32));
$l17 = (namespace\__loadI64($l15 + 40));
$l21 = (namespace\__loadI64($l15 + 48));
namespace\f64($l15);
namespace\__storeI64($l15 + 16, (namespace\__loadI64($l8 + 136)));
namespace\__storeI64($l15 + 8, (namespace\__loadI64($l8 + 128)));
namespace\__storeI64($l15, (namespace\__loadI64($l8 + 120)));
namespace\__storeI64($l15 + 48, ((($l21 ^ \PHP_INT_MIN) < ($l12 ^ \PHP_INT_MIN))) ? $l12 : $l21);
namespace\__storeI64($l15 + 40, ((($l12 ^ \PHP_INT_MIN) < ($l17 ^ \PHP_INT_MIN))) ? $l12 : $l17);
namespace\__storeI64($l15 + 32, ((($l14 ^ \PHP_INT_MIN) < ($l9 ^ \PHP_INT_MIN))) ? $l9 : $l14);
namespace\__storeI64($l15 + 24, ((($l9 ^ \PHP_INT_MIN) < ($l13 ^ \PHP_INT_MIN))) ? $l9 : $l13);
$l12 = $l19;
continue 1;
B85:
$l15 = (namespace\f74(($l8 + 144) & 0xFFFFFFFF, 56, 47610947));
namespace\__storeI64($l15 + 48, $l12);
namespace\__storeI64($l15 + 40, $l12);
namespace\__storeI64($l15 + 32, $l9);
namespace\__storeI64($l15 + 24, $l9);
namespace\__storeI64($l15 + 16, (namespace\__loadI64($l8 + 136)));
namespace\__storeI64($l15 + 8, (namespace\__loadI64($l8 + 128)));
namespace\__storeI64($l15, (namespace\__loadI64($l8 + 120)));
$l12 = $l19;
continue 1;
}
B28:
$l13 = (namespace\__loadI64($l8 + 152));
if ((($l13 === 0))) { goto B147; }
$l14 = (namespace\__loadI64($l6 + 8));
$l17 = ((($l3 ^ \PHP_INT_MIN) < ($l4 ^ \PHP_INT_MIN))) ? $l4 : $l3;
if (((($l17 ^ \PHP_INT_MIN) < ($l14 ^ \PHP_INT_MIN)))) { goto B152; }
F2487::run($l6, namespace\__add64(((\is_int($v64 = $l17 - $l14) ? $v64 : namespace\__sub64($l17, $l14))), 1));
while (true) {
if ((++$__bloodpdfEngineTicks & 8191) === 0) namespace\__deadline();
$l14 = (namespace\__loadI64($l6 + 8));
if (((($l17 ^ \PHP_INT_MIN) < ($l14 ^ \PHP_INT_MIN)))) { goto B152; }
$l15 = (namespace\f74($l6, 24, 47610947));
namespace\__zero24($l15);
continue 1;
}
B152:
$l12 = (\is_int($v64 = $l5 + 1) ? $v64 : namespace\__add64($l5, 1));
if ((($l12 === 0))) { goto B177; }
$l17 = (namespace\__loadI64($l7 + 8));
if ((!(($l17 ^ \PHP_INT_MIN) < ($l12 ^ \PHP_INT_MIN)))) { goto B181; }
F2487::run($l7, (\is_int($v64 = $l12 - $l17) ? $v64 : namespace\__sub64($l12, $l17)));
while (true) {
if ((++$__bloodpdfEngineTicks & 8191) === 0) namespace\__deadline();
$l17 = (namespace\__loadI64($l7 + 8));
if ((!(($l17 ^ \PHP_INT_MIN) < ($l12 ^ \PHP_INT_MIN)))) { goto B181; }
$l15 = (namespace\f74($l7, 24, 47610947));
namespace\__zero24($l15);
continue 1;
}
B181:
$l22 = (namespace\__loadI32($l7));
$l1 = (namespace\__loadI32($l6));
$l2 = (namespace\__loadI64($l7 + 16));
$l21 = (namespace\__loadI64($l6 + 16));
$l10 = (($l8 + 24) & 0xFFFFFFFF) | 4;
$l20 = (($l8 + 48) & 0xFFFFFFFF) | 4;
$l18 = (($l8 + 72) & 0xFFFFFFFF) | 4;
$l16 = (($l8 + 96) & 0xFFFFFFFF) | 4;
$l15 = (namespace\__loadI32($l8 + 144));
while (true) {
if ((++$__bloodpdfEngineTicks & 8191) === 0) namespace\__deadline();
if ((($l13 === 0))) { goto B147; }
$l12 = (namespace\__loadI64((($l15 + 48) & 0xFFFFFFFF)));
$l11 = (namespace\__loadI64((($l15 + 32) & 0xFFFFFFFF)));
$l19 = (namespace\__loadI64((($l15 + 24) & 0xFFFFFFFF)));
$l9 = (namespace\__loadI64((($l15 + 40) & 0xFFFFFFFF)));
if ((!(($l9 ^ \PHP_INT_MIN) < ($l14 ^ \PHP_INT_MIN)))) { goto B225; }
namespace\__storeI64($l16, 0);
namespace\__storeI64($l16 + 8, 0);
namespace\__storeI32($l16 + 16, 0);
namespace\__storeI32($l8 + 96, 1097744);
namespace\f192($l15, ($l8 + 96) & 0xFFFFFFFF);
namespace\f187(($l8 + 96) & 0xFFFFFFFF, 1050811, 6, 47610947);
$l23 = ($l9 & 0xFFFFFFFF);
$l9 = (namespace\__loadI64($l8 + 112));
$l4 = (namespace\__loadI64($l8 + 104));
$l24 = (namespace\__loadI32($l8 + 100));
$l25 = (namespace\__loadI32($l8 + 96));
if ((($l21 !== 0))) { goto B245; }
namespace\__store24($l8 + 168, 0, $l14, $l1);
F2488::run(($l8 + 168) & 0xFFFFFFFF, $l14, $l14);
$l1 = (namespace\__loadI32($l8 + 168));
$l14 = (namespace\__loadI64($l8 + 176));
$l21 = (namespace\__loadI64($l8 + 184));
namespace\__store24($l6, $l21, $l14, $l1);
B245:
F2165::run(($l1 + ((($l23 * 24) & 0xFFFFFFFF))) & 0xFFFFFFFF, $l25, $l24, $l4, $l9);
B225:
$l12 = (\is_int($v64 = $l12 + 1) ? $v64 : namespace\__add64($l12, 1));
if ((($l12 === 0))) { goto B176; }
if ((!(($l12 ^ \PHP_INT_MIN) < ($l14 ^ \PHP_INT_MIN)))) { goto B269; }
namespace\__storeI64($l18, 0);
namespace\__storeI64($l18 + 8, 0);
namespace\__storeI32($l18 + 16, 0);
namespace\__storeI32($l8 + 72, 1097744);
namespace\f192($l15, ($l8 + 72) & 0xFFFFFFFF);
namespace\f187(($l8 + 72) & 0xFFFFFFFF, 1059537, 4, 47610947);
if ((!(($l12 ^ \PHP_INT_MIN) < ($l14 ^ \PHP_INT_MIN)))) { goto B175; }
$l23 = ($l12 & 0xFFFFFFFF);
$l12 = (namespace\__loadI64($l8 + 88));
$l9 = (namespace\__loadI64($l8 + 80));
$l24 = (namespace\__loadI32($l8 + 76));
$l25 = (namespace\__loadI32($l8 + 72));
if ((($l21 !== 0))) { goto B289; }
namespace\__store24($l8 + 168, 0, $l14, $l1);
F2488::run(($l8 + 168) & 0xFFFFFFFF, $l14, $l14);
$l1 = (namespace\__loadI32($l8 + 168));
$l14 = (namespace\__loadI64($l8 + 176));
$l21 = (namespace\__loadI64($l8 + 184));
namespace\__store24($l6, $l21, $l14, $l1);
B289:
F2165::run(($l1 + ((($l23 * 24) & 0xFFFFFFFF))) & 0xFFFFFFFF, $l25, $l24, $l9, $l12);
B269:
if ((!(($l19 ^ \PHP_INT_MIN) < ($l17 ^ \PHP_INT_MIN)))) { goto B310; }
namespace\__storeI64($l20, 0);
namespace\__storeI64($l20 + 8, 0);
namespace\__storeI32($l20 + 16, 0);
namespace\__storeI32($l8 + 48, 1097744);
namespace\f192($l15, ($l8 + 48) & 0xFFFFFFFF);
namespace\f187(($l8 + 48) & 0xFFFFFFFF, 1050811, 6, 47610947);
$l23 = ($l19 & 0xFFFFFFFF);
$l12 = (namespace\__loadI64($l8 + 64));
$l19 = (namespace\__loadI64($l8 + 56));
$l24 = (namespace\__loadI32($l8 + 52));
$l25 = (namespace\__loadI32($l8 + 48));
if ((($l2 !== 0))) { goto B328; }
namespace\__store24($l8 + 168, 0, $l17, $l22);
F2488::run(($l8 + 168) & 0xFFFFFFFF, $l17, $l17);
$l22 = (namespace\__loadI32($l8 + 168));
$l17 = (namespace\__loadI64($l8 + 176));
$l2 = (namespace\__loadI64($l8 + 184));
namespace\__store24($l7, $l2, $l17, $l22);
B328:
F2165::run(($l22 + ((($l23 * 24) & 0xFFFFFFFF))) & 0xFFFFFFFF, $l25, $l24, $l19, $l12);
B310:
$l12 = (\is_int($v64 = $l11 + 1) ? $v64 : namespace\__add64($l11, 1));
if ((($l12 === 0))) { goto B174; }
if ((!(($l12 ^ \PHP_INT_MIN) < ($l17 ^ \PHP_INT_MIN)))) { goto B352; }
namespace\__storeI64($l10, 0);
namespace\__storeI64($l10 + 8, 0);
namespace\__storeI32($l10 + 16, 0);
namespace\__storeI32($l8 + 24, 1097744);
namespace\f192($l15, ($l8 + 24) & 0xFFFFFFFF);
namespace\f187(($l8 + 24) & 0xFFFFFFFF, 1059537, 4, 47610947);
if ((!(($l12 ^ \PHP_INT_MIN) < ($l17 ^ \PHP_INT_MIN)))) { goto B173; }
$l23 = ($l12 & 0xFFFFFFFF);
$l12 = (namespace\__loadI64($l8 + 40));
$l19 = (namespace\__loadI64($l8 + 32));
$l24 = (namespace\__loadI32($l8 + 28));
$l25 = (namespace\__loadI32($l8 + 24));
if ((($l2 !== 0))) { goto B372; }
namespace\__store24($l8 + 168, 0, $l17, $l22);
F2488::run(($l8 + 168) & 0xFFFFFFFF, $l17, $l17);
$l22 = (namespace\__loadI32($l8 + 168));
$l17 = (namespace\__loadI64($l8 + 176));
$l2 = (namespace\__loadI64($l8 + 184));
namespace\__store24($l7, $l2, $l17, $l22);
B372:
F2165::run(($l22 + ((($l23 * 24) & 0xFFFFFFFF))) & 0xFFFFFFFF, $l25, $l24, $l19, $l12);
B352:
$l13 = (\is_int($v64 = $l13 + -1) ? $v64 : namespace\__add64($l13, -1));
$l15 = ($l15 + 56) & 0xFFFFFFFF;
continue 1;
}
B177:
namespace\f45(23805473, 131);
namespace\__trap();
B176:
namespace\f45(23805473, 192);
namespace\__trap();
B175:
namespace\f48(23805473, 197);
namespace\__trap();
B174:
namespace\f45(23805473, 236);
namespace\__trap();
B173:
namespace\f48(23805473, 241);
namespace\__trap();
B147:
namespace\__storeI64($l0 + 16, (namespace\__loadI64($l8 + 160)));
namespace\__storeI64($l0 + 8, (namespace\__loadI64($l8 + 152)));
namespace\__storeI64($l0, (namespace\__loadI64($l8 + 144)));
$__bloodpdfEngineG0 = ($l8 + 192) & 0xFFFFFFFF;
return;
B27:
$l9 = (\is_int($v64 = $l9 + 1) ? $v64 : namespace\__add64($l9, 1));
continue 1;
}
}
}
