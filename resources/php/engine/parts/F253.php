<?php
namespace JoDeveloper\LaravelPdf\Generated\Engine;
final class F253 {
public static function run($l0, $l1, $l2, $l3) {
global $__bloodpdfEngineTicks;
global $__bloodpdfEngineM, $__bloodpdfEngineN;
global $__bloodpdfEngineG0;
$l5 = 0;
$l6 = 0;
$l7 = 0;
$l8 = 0;
$l9 = 0;
$l10 = 0;
$l11 = 0;
$l4 = ($__bloodpdfEngineG0 - 480) & 0xFFFFFFFF;
$__bloodpdfEngineG0 = $l4;
namespace\__zero24($l4 + 240);
$l5 = ((($l4 + 56) & 0xFFFFFFFF) + 24) & 0xFFFFFFFF;
$l6 = ((($l4 + 376) & 0xFFFFFFFF) + 8) & 0xFFFFFFFF;
$l7 = ((($l4 + 264) & 0xFFFFFFFF) + 8) & 0xFFFFFFFF;
while (true) {
if ((++$__bloodpdfEngineTicks & 8191) === 0) namespace\__deadline();
if ((($l3 === 0))) { goto B22; }
if (((((namespace\__loadI64($l1 + 32)) ^ \PHP_INT_MIN) < (128 ^ \PHP_INT_MIN)))) { goto B25; }
namespace\__store24($l4 + 216, 0, 12, 1091004);
namespace\f184($l2, ($l4 + 216) & 0xFFFFFFFF);
namespace\f179(($l4 + 216) & 0xFFFFFFFF, 1089618, 47, 2594317933);
$l8 = (namespace\f69(($l4 + 240) & 0xFFFFFFFF, 24, 2594317933));
namespace\__storeI64($l8 + 16, (namespace\__loadI64($l4 + 232)));
namespace\__storeI64($l8 + 8, (namespace\__loadI64($l4 + 224)));
namespace\__storeI64($l8, (namespace\__loadI64($l4 + 216)));
goto B20;
B25:
if (((((namespace\__loadI64($l1 + 96)) ^ \PHP_INT_MIN) < (134217728 ^ \PHP_INT_MIN)))) { goto B45; }
namespace\__store24($l4 + 192, 0, 12, 1091004);
namespace\f184($l2, ($l4 + 192) & 0xFFFFFFFF);
namespace\f179(($l4 + 192) & 0xFFFFFFFF, 1090284, 57, 2594317933);
$l8 = (namespace\f69(($l4 + 240) & 0xFFFFFFFF, 24, 2594317933));
namespace\__storeI64($l8 + 16, (namespace\__loadI64($l4 + 208)));
namespace\__storeI64($l8 + 8, (namespace\__loadI64($l4 + 200)));
namespace\__storeI64($l8, (namespace\__loadI64($l4 + 192)));
goto B20;
B45:
$l8 = ($l2 + 80) & 0xFFFFFFFF;
if ((((namespace\__loadI64($l8)) === 0))) { goto B65; }
namespace\__storeI64($l4 + 136, (namespace\__loadI64((($l2 + 88) & 0xFFFFFFFF))));
namespace\__storeI64($l4 + 128, (namespace\__loadI64($l8)));
namespace\__storeI64($l4 + 120, (namespace\__loadI64((($l2 + 72) & 0xFFFFFFFF))));
F254::run(($l4 + 120) & 0xFFFFFFFF);
goto B21;
B65:
$l9 = (namespace\__loadI64((($l2 + 40) & 0xFFFFFFFF)));
$t19 = namespace\__loadI64((($l2 + 32) & 0xFFFFFFFF));
if (((((($l9 < -6917529027641081856)) ? (((($l9 >> 56) & 255)) & 31) : $t19) === 0))) { goto B20; }
F255::run(($l4 + 264) & 0xFFFFFFFF, 0, ($l2 + 24) & 0xFFFFFFFF, 0);
if (((namespace\__loadI328U($l4 + 264)))) { goto B86; }
namespace\__copy($__bloodpdfEngineM, ($l4 + 376) & 0xFFFFFFFF, $l7, 104);
$t24 = ((namespace\__loadI328U($l4 + 376)) + 4294967294) & 0xFFFFFFFF;
if ($t24 === 0) { goto B92; } elseif ($t24 === 1) { goto B94; } else { goto B93; }
B94:
$l9 = (namespace\__loadI64($l4 + 424));
$l10 = (namespace\__loadI64($l4 + 416));
$l8 = (namespace\__loadI32($l4 + 412));
$l11 = (namespace\__loadI32($l4 + 408));
if ((((namespace\__loadI64($l4 + 400)) < 1))) { goto B91; }
namespace\f64($l6);
goto B91;
B93:
F256::run(($l4 + 376) & 0xFFFFFFFF);
$l8 = 1060802;
$l11 = 0;
$l9 = 35;
$l10 = 0;
goto B85;
B92:
$l9 = (namespace\__loadI64($l4 + 400));
$l10 = (namespace\__loadI64($l4 + 392));
$l8 = (namespace\__loadI32($l4 + 388));
$l11 = (namespace\__loadI32($l4 + 384));
B91:
namespace\__storeI64($l4 + 136, $l9);
namespace\__storeI64($l4 + 128, $l10);
namespace\__storeI32($l4 + 124, $l8);
namespace\__storeI32($l4 + 120, $l11);
goto B21;
B86:
$l10 = (namespace\__loadI64($l4 + 288));
$l9 = (namespace\__loadI64($l4 + 280));
$l11 = (namespace\__loadI32($l4 + 276));
$l8 = (namespace\__loadI32($l4 + 272));
B85:
namespace\__storeI64($l4 + 184, $l10);
namespace\__storeI64($l4 + 176, $l9);
namespace\__storeI32($l4 + 172, $l11);
namespace\__storeI32($l4 + 168, $l8);
namespace\__store24($l4 + 144, 0, 12, 1091004);
namespace\f184($l2, ($l4 + 144) & 0xFFFFFFFF);
namespace\f179(($l4 + 144) & 0xFFFFFFFF, 1094537, 3, 2594317933);
namespace\f184(($l4 + 168) & 0xFFFFFFFF, ($l4 + 144) & 0xFFFFFFFF);
if ((((namespace\__loadI64($l4 + 184)) < 1))) { goto B155; }
namespace\f64(($l4 + 168) & 0xFFFFFFFF);
B155:
$l8 = (namespace\f69(($l4 + 240) & 0xFFFFFFFF, 24, 2594317933));
namespace\__storeI64($l8 + 16, (namespace\__loadI64($l4 + 160)));
namespace\__storeI64($l8 + 8, (namespace\__loadI64($l4 + 152)));
namespace\__storeI64($l8, (namespace\__loadI64($l4 + 144)));
goto B20;
B22:
namespace\__storeI64($l0 + 16, (namespace\__loadI64($l4 + 256)));
namespace\__storeI64($l0 + 8, (namespace\__loadI64($l4 + 248)));
namespace\__storeI64($l0, (namespace\__loadI64($l4 + 240)));
$__bloodpdfEngineG0 = ($l4 + 480) & 0xFFFFFFFF;
return;
B21:
$l9 = (namespace\__loadI64($l2 + 16));
namespace\__storeI64($l4 + 72, $l9);
namespace\__storeI64($l4 + 64, (namespace\__loadI64($l2 + 8)));
namespace\__storeI64($l4 + 56, (namespace\__loadI64($l2)));
if ((($l9 > 0))) { goto B188; }
if ((($l9 !== -5764607523034234880))) { goto B187; }
B188:
namespace\f115(($l4 + 56) & 0xFFFFFFFF);
B187:
namespace\__storeI64($l5, (namespace\__loadI64($l4 + 120)));
namespace\__storeI64($l5 + 8, (namespace\__loadI64($l4 + 128)));
namespace\__storeI64($l5 + 16, (namespace\__loadI64($l4 + 136)));
namespace\__storeI328($l4 + 116, (namespace\__loadI328U((($l2 + 108) & 0xFFFFFFFF))));
namespace\__storeI32($l4 + 112, (namespace\__loadI32((($l2 + 104) & 0xFFFFFFFF))));
namespace\__storeF64($l4 + 104, (namespace\__loadF64((($l2 + 96) & 0xFFFFFFFF))));
F257::run(($l4 + 264) & 0xFFFFFFFF, $l1, ($l4 + 56) & 0xFFFFFFFF, 1);
if ((((namespace\__loadI328U($l4 + 264)) === 0))) { goto B20; }
namespace\__storeI64($l4 + 48, (namespace\__loadI64($l4 + 288)));
namespace\__storeI64($l4 + 40, (namespace\__loadI64($l4 + 280)));
namespace\__storeI64($l4 + 32, (namespace\__loadI64($l4 + 272)));
namespace\__store24($l4 + 8, 0, 12, 1091004);
namespace\f184($l2, ($l4 + 8) & 0xFFFFFFFF);
namespace\f179(($l4 + 8) & 0xFFFFFFFF, 1094537, 3, 2594317933);
namespace\f184(($l4 + 32) & 0xFFFFFFFF, ($l4 + 8) & 0xFFFFFFFF);
if ((((namespace\__loadI64($l4 + 48)) < 1))) { goto B225; }
namespace\f64(($l4 + 32) & 0xFFFFFFFF);
B225:
$l8 = (namespace\f69(($l4 + 240) & 0xFFFFFFFF, 24, 2594317933));
namespace\__storeI64($l8 + 16, (namespace\__loadI64($l4 + 24)));
namespace\__storeI64($l8 + 8, (namespace\__loadI64($l4 + 16)));
namespace\__storeI64($l8, (namespace\__loadI64($l4 + 8)));
B20:
$l3 = (\is_int($v64 = $l3 + -1) ? $v64 : namespace\__add64($l3, -1));
$l2 = ($l2 + 112) & 0xFFFFFFFF;
continue 1;
}
}
}
