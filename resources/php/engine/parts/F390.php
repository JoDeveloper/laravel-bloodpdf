<?php
namespace JoDeveloper\LaravelPdf\Generated\Engine;
final class F390 {
public static function run($l0, $l1, $l2, $l3, $l4) {
global $__bloodpdfEngineTicks;
global $__bloodpdfEngineG0;
$l7 = 0;
$l8 = 0;
$l9 = 0;
$l5 = ($__bloodpdfEngineG0 - 192) & 0xFFFFFFFF;
$__bloodpdfEngineG0 = $l5;
$l6 = (namespace\__loadI328U($l3 + 72));
if (((((200 >> ($l6 & 31)) & 1) === 0))) { goto B8; }
$l6 = ($l6 + 4294967293) & 0xFFFFFFFF;
if ((($l6 <= 4))) { goto B14; }
$l7 = 6;
$l6 = 1060355;
goto B13;
B14:
$l7 = (namespace\__loadI64((($l6 << (3 & 31)) & 0xFFFFFFFF) + 1218224));
$l6 = (namespace\__loadI32((($l6 << (2 & 31)) & 0xFFFFFFFF) + 1218200));
B13:
namespace\__storeI64($l5 + 176, $l7);
namespace\__storeI32($l5 + 172, 0);
namespace\__storeI32($l5 + 168, $l6);
namespace\__storeI64($l5 + 184, 0);
if (((((($l2 < -6917529027641081856)) ? (((($l2 >> 56) & 255)) & 31) : $l1) !== 0))) { goto B31; }
namespace\__store24($l5 + 144, 0, 14, 1090905);
namespace\f184(($l5 + 168) & 0xFFFFFFFF, ($l5 + 144) & 0xFFFFFFFF);
namespace\f179(($l5 + 144) & 0xFFFFFFFF, 1090342, 65, 3948039185);
$l6 = (namespace\f69($l4, 24, 3948039185));
namespace\__storeI64($l6 + 16, (namespace\__loadI64($l5 + 160)));
namespace\__storeI64($l6 + 8, (namespace\__loadI64($l5 + 152)));
namespace\__storeI64($l6, (namespace\__loadI64($l5 + 144)));
B31:
$l2 = (namespace\__loadI64((($l3 + 64) & 0xFFFFFFFF)));
$t11 = namespace\__loadI64((($l3 + 56) & 0xFFFFFFFF));
if (((((($l2 < -6917529027641081856)) ? (((($l2 >> 56) & 255)) & 31) : $t11) !== 0))) { goto B49; }
$l2 = (namespace\__loadI64($l0 + 40));
$t14 = namespace\__loadI64($l0 + 32);
if (((((($l2 < -6917529027641081856)) ? (((($l2 >> 56) & 255)) & 31) : $t14) !== 0))) { goto B49; }
namespace\__store24($l5 + 120, 0, 14, 1090905);
namespace\f184(($l5 + 168) & 0xFFFFFFFF, ($l5 + 120) & 0xFFFFFFFF);
namespace\f179(($l5 + 120) & 0xFFFFFFFF, 1089961, 58, 3948039185);
$l3 = (namespace\f69($l4, 24, 3948039185));
namespace\__storeI64($l3 + 16, (namespace\__loadI64($l5 + 136)));
namespace\__storeI64($l3 + 8, (namespace\__loadI64($l5 + 128)));
namespace\__storeI64($l3, (namespace\__loadI64($l5 + 120)));
B49:
$l3 = ((namespace\__loadI32($l0)) + 112) & 0xFFFFFFFF;
$l2 = (namespace\__loadI64($l0 + 8));
$l2 = namespace\__add64(((((1 ^ \PHP_INT_MIN) < ($l2 ^ \PHP_INT_MIN))) ? $l2 : 1), -1);
$l6 = 0;
$l8 = 0;
$l7 = 0;
while (true) {
if ((++$__bloodpdfEngineTicks & 8191) === 0) namespace\__deadline();
if ((($l2 === 0))) { goto B83; }
$l1 = (namespace\__loadI64((($l3 + 16) & 0xFFFFFFFF)));
$t24 = namespace\__loadI64((($l3 + 8) & 0xFFFFFFFF));
$l9 = (int)(($l1 < -6917529027641081856));
$l1 = ($l9) ? (((($l1 >> 56) & 255)) & 31) : $t24;
if ((($l1 !== 6))) { goto B89; }
$l0 = 0;
$t26 = namespace\__loadI32($l3);
if (((namespace\f21(($l9) ? $l3 : $t26, 1058346, 6)))) { goto B88; }
$l1 = (namespace\__loadI64((($l3 + 40) & 0xFFFFFFFF)));
$t30 = namespace\__loadI64((($l3 + 32) & 0xFFFFFFFF));
$l7 = namespace\__add64($l7, (((int)((((($l1 < -6917529027641081856)) ? (((($l1 >> 56) & 255)) & 31) : $t30) === 0)))));
goto B88;
B89:
$l0 = 0;
if ((($l1 !== 2))) { goto B88; }
$t32 = namespace\__loadI32($l3);
$t33 = namespace\__loadI6416U((($l9) ? $l3 : $t32));
$l1 = namespace\__rotl64(((\is_int($v64 = $t33 + -12616) ? $v64 : namespace\__add64($t33, -12616))), 56);
if ((((5 ^ \PHP_INT_MIN) < ($l1 ^ \PHP_INT_MIN)))) { goto B88; }
$l0 = ((($l1 & 0xFFFFFFFF)) + 1) & 0xFFFFFFFF;
B88:
$l9 = $l0 & 255;
if (((((((int)(($l9 === 0))) | $l6) & 1) === 0))) { goto B119; }
$l8 = ($l9) ? $l0 : $l8;
$l6 = ((int)(($l9 !== 0))) | $l6;
goto B118;
B119:
$l6 = 0;
if ((($l9 <= ((($l8 + 1) & 0xFFFFFFFF) & 255)))) { goto B128; }
if (($l8 & 255)) { goto B132; }
namespace\__store24($l5 + 96, 0, 14, 1090905);
namespace\f184(($l5 + 168) & 0xFFFFFFFF, ($l5 + 96) & 0xFFFFFFFF);
namespace\f179(($l5 + 96) & 0xFFFFFFFF, 1062229, 32, 3948039185);
F572::run($l0, ($l5 + 96) & 0xFFFFFFFF);
namespace\f179(($l5 + 96) & 0xFFFFFFFF, 1089148, 14, 3948039185);
namespace\__storeI64($l5 + 40, (namespace\__loadI64($l5 + 112)));
namespace\__storeI64($l5 + 32, (namespace\__loadI64($l5 + 104)));
namespace\__storeI64($l5 + 24, (namespace\__loadI64($l5 + 96)));
$l6 = ($l5 + 24) & 0xFFFFFFFF;
goto B131;
B132:
namespace\__store24($l5 + 72, 0, 14, 1090905);
namespace\f184(($l5 + 168) & 0xFFFFFFFF, ($l5 + 72) & 0xFFFFFFFF);
namespace\f179(($l5 + 72) & 0xFFFFFFFF, 1062193, 35, 3948039185);
F572::run($l8, ($l5 + 72) & 0xFFFFFFFF);
namespace\f179(($l5 + 72) & 0xFFFFFFFF, 1062262, 5, 3948039185);
F572::run($l0, ($l5 + 72) & 0xFFFFFFFF);
namespace\f179(($l5 + 72) & 0xFFFFFFFF, 1090604, 1, 3948039185);
namespace\__storeI64($l5 + 16, (namespace\__loadI64($l5 + 88)));
namespace\__storeI64($l5 + 8, (namespace\__loadI64($l5 + 80)));
namespace\__storeI64($l5, (namespace\__loadI64($l5 + 72)));
$l6 = $l5;
B131:
$l9 = (namespace\f69($l4, 24, 3948039185));
namespace\__storeI64($l9 + 16, (namespace\__loadI64($l6 + 16)));
namespace\__storeI64($l9 + 8, (namespace\__loadI64($l6 + 8)));
namespace\__storeI64($l9, (namespace\__loadI64($l6)));
$l6 = 1;
B128:
$l8 = $l0;
B118:
$l2 = (\is_int($v64 = $l2 + -1) ? $v64 : namespace\__add64($l2, -1));
$l3 = ($l3 + 112) & 0xFFFFFFFF;
continue 1;
}
B83:
if ((($l7 === 0))) { goto B187; }
namespace\__store24($l5 + 48, 0, 14, 1090905);
namespace\f184(($l5 + 168) & 0xFFFFFFFF, ($l5 + 48) & 0xFFFFFFFF);
if ((((namespace\__loadI64($l5 + 184)) < 1))) { goto B195; }
namespace\f64(($l5 + 168) & 0xFFFFFFFF);
B195:
namespace\f179(($l5 + 48) & 0xFFFFFFFF, 1094533, 3, 3948039185);
F178::run(($l5 + 48) & 0xFFFFFFFF, $l7);
namespace\f179(($l5 + 48) & 0xFFFFFFFF, 1089795, 99, 3948039185);
$l3 = (namespace\f69($l4, 24, 3948039185));
namespace\__storeI64($l3 + 16, (namespace\__loadI64($l5 + 64)));
namespace\__storeI64($l3 + 8, (namespace\__loadI64($l5 + 56)));
namespace\__storeI64($l3, (namespace\__loadI64($l5 + 48)));
goto B8;
B187:
if ((((namespace\__loadI64($l5 + 184)) < 1))) { goto B8; }
namespace\f64(($l5 + 168) & 0xFFFFFFFF);
B8:
$__bloodpdfEngineG0 = ($l5 + 192) & 0xFFFFFFFF;
}
}
