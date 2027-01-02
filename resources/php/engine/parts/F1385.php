<?php
namespace JoDeveloper\LaravelPdf\Generated\Engine;
final class F1385 {
public static function run($l0, $l1, $l2, $l3) {
global $__bloodpdfEngineTicks;
global $__bloodpdfEngineM, $__bloodpdfEngineN;
global $__bloodpdfEngineG0;
$l5 = 0;
$l6 = 0;
$l7 = 0;
$l8 = 0;
$l9 = 0;
$l4 = ($__bloodpdfEngineG0 - 432) & 0xFFFFFFFF;
$__bloodpdfEngineG0 = $l4;
$t0 = namespace\__loadI64($l1 + 4856);
if ((!((16777215 ^ \PHP_INT_MIN) < ($t0 ^ \PHP_INT_MIN)))) { goto B12; }
namespace\__storeI64($l4 + 424, 0);
namespace\__storeI32($l4 + 412, 0);
namespace\__storeI64($l4 + 388, 0);
namespace\__storeI32($l4 + 384, 1098293);
namespace\__storeI64($l4 + 396, 0);
namespace\__storeI32($l4 + 404, 0);
$l5 = $l3 & 1;
namespace\__storeI64($l4 + 416, ($l5) ? 8 : 3);
namespace\__storeI32($l4 + 408, ($l5) ? 1059385 : 1057409);
namespace\f184(($l4 + 408) & 0xFFFFFFFF, ($l4 + 384) & 0xFFFFFFFF);
namespace\f179(($l4 + 384) & 0xFFFFFFFF, 1060530, 46, 1596444081);
$t2 = namespace\__loadI32($l4 + 384);
$t3 = namespace\__loadI32($l4 + 388);
$t4 = namespace\__loadI64($l4 + 392);
$t5 = namespace\__loadI64($l4 + 400);
F327::run(($l1 + 4664) & 0xFFFFFFFF, $t2, $t3, $t4, $t5);
namespace\__storeI328($l0, 0);
goto B11;
B12:
$l6 = ((namespace\__loadI32($l1 + 4400)) + 72) & 0xFFFFFFFF;
$l7 = (namespace\__loadI64($l1 + 4408));
$l5 = ($l7 & 0xFFFFFFFF);
while (true) {
if ((++$__bloodpdfEngineTicks & 8191) === 0) namespace\__deadline();
if ((($l7 === 0))) { goto B40; }
$l8 = (namespace\__loadI32($l6));
$l5 = (($l8 > $l5)) ? $l8 : $l5;
$l7 = (\is_int($v64 = $l7 + -1) ? $v64 : namespace\__add64($l7, -1));
$l6 = ($l6 + 96) & 0xFFFFFFFF;
continue 1;
}
B40:
$l5 = ($l5 + 1) & 0xFFFFFFFF;
if ((($l5 === 0))) { goto B10; }
$l6 = (namespace\__loadI32($l1 + 4896));
F270::run(($l4 + 32) & 0xFFFFFFFF, ($l1 + 3864) & 0xFFFFFFFF, (($l6 > $l5)) ? $l6 : $l5, $l2);
if (((namespace\__loadI328U($l4 + 32)))) { goto B59; }
namespace\__copy($__bloodpdfEngineM, ($l4 + 272) & 0xFFFFFFFF, ($l4 + 40) & 0xFFFFFFFF, 112);
if (((namespace\__loadI328U($l4 + 272)))) { goto B65; }
namespace\f65(($l4 + 8) & 0xFFFFFFFF, $l2);
$l7 = (namespace\__loadI64($l4 + 24));
namespace\__storeI64($l4 + 192, $l7);
$l9 = (namespace\__loadI64($l4 + 16));
namespace\__storeI64($l4 + 184, $l9);
namespace\__storeI64($l4 + 176, (namespace\__loadI64($l4 + 8)));
$l9 = (($l7 < -6917529027641081856)) ? (((($l7 >> 56) & 255)) & 31) : $l9;
if ((($l7 < 1))) { goto B79; }
namespace\f64(($l4 + 176) & 0xFFFFFFFF);
B79:
if ((($l9 === 0))) { goto B64; }
if (((($l3 & 1) === 0))) { goto B86; }
namespace\__storeI328($l1 + 4997, 1);
goto B64;
B86:
namespace\__storeI328($l1 + 4996, 1);
goto B64;
B65:
namespace\__storeI64($l4 + 168, 0);
namespace\__storeI32($l4 + 156, 0);
$l5 = $l3 & 1;
namespace\__storeI64($l4 + 160, ($l5) ? 8 : 3);
namespace\__storeI32($l4 + 152, ($l5) ? 1059385 : 1057409);
F335::run(($l4 + 280) & 0xFFFFFFFF, ($l4 + 152) & 0xFFFFFFFF, ($l1 + 4664) & 0xFFFFFFFF);
B64:
namespace\__copy($__bloodpdfEngineM, $l0, ($l4 + 272) & 0xFFFFFFFF, 112);
goto B11;
B59:
$l7 = (namespace\__loadI64($l4 + 56));
namespace\__storeI64($l4 + 264, $l7);
namespace\__storeI64($l4 + 256, (namespace\__loadI64($l4 + 48)));
namespace\__storeI64($l4 + 248, (namespace\__loadI64($l4 + 40)));
namespace\__storeI64($l4 + 240, 0);
namespace\__storeI32($l4 + 228, 0);
namespace\__storeI64($l4 + 204, 0);
namespace\__storeI32($l4 + 200, 1098293);
namespace\__storeI64($l4 + 212, 0);
namespace\__storeI32($l4 + 220, 0);
$l5 = $l3 & 1;
namespace\__storeI64($l4 + 232, ($l5) ? 8 : 3);
namespace\__storeI32($l4 + 224, ($l5) ? 1059385 : 1057409);
namespace\f184(($l4 + 224) & 0xFFFFFFFF, ($l4 + 200) & 0xFFFFFFFF);
namespace\f179(($l4 + 200) & 0xFFFFFFFF, 1094516, 16, 1596444081);
namespace\f184(($l4 + 248) & 0xFFFFFFFF, ($l4 + 200) & 0xFFFFFFFF);
if ((($l7 < 1))) { goto B124; }
namespace\f64(($l4 + 248) & 0xFFFFFFFF);
B124:
$t26 = namespace\__loadI32($l4 + 200);
$t27 = namespace\__loadI32($l4 + 204);
$t28 = namespace\__loadI64($l4 + 208);
$t29 = namespace\__loadI64($l4 + 216);
F327::run(($l1 + 4664) & 0xFFFFFFFF, $t26, $t27, $t28, $t29);
namespace\__storeI328($l0, 0);
B11:
$__bloodpdfEngineG0 = ($l4 + 432) & 0xFFFFFFFF;
return;
B10:
namespace\f45(798222040, 49);
namespace\__trap();
}
}
