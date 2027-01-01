<?php
namespace JoDeveloper\LaravelPdf\Generated\Engine;
final class F1218 {
public static function run($l0, $l1, $l2) {
global $__bloodpdfEngineTicks;
global $__bloodpdfEngineM, $__bloodpdfEngineN;
global $__bloodpdfEngineG0;
$l4 = 0;
$l5 = 0;
$l6 = 0;
$l7 = 0;
$l8 = 0;
$l9 = 0;
$l10 = 0;
$l11 = 0;
$l12 = 0;
$l13 = 0;
$l14 = 0;
$l15 = 0;
$l16 = 0;
$l17 = 0.0;
$l18 = 0.0;
$l19 = 0.0;
$l20 = 0.0;
$l21 = 0;
$l22 = 0.0;
$l23 = 0.0;
$l3 = ($__bloodpdfEngineG0 - 208) & 0xFFFFFFFF;
$__bloodpdfEngineG0 = $l3;
F1158::run(($l3 + 176) & 0xFFFFFFFF, $l1, $l2);
if (($addr = $l3 + 206) < 0 || $addr + 2 > $__bloodpdfEngineN) namespace\__oob($addr);
$t0 = \unpack('v', $__bloodpdfEngineM, $addr)[1];
F141::run(($l3 + 156) & 0xFFFFFFFF, $l1, $t0);
if (($addr = $l3 + 204) < 0 || $addr + 2 > $__bloodpdfEngineN) namespace\__oob($addr);
$l4 = (\unpack('v', $__bloodpdfEngineM, $addr)[1]);
$l5 = $l4;
if (($l4)) { goto B34; }
$l6 = 0;
$l7 = 0;
goto B33;
B34:
namespace\f78(($l3 + 96) & 0xFFFFFFFF, 0, 0, 0, 2, $l5, 0, 1522653335);
$l7 = (namespace\__loadI32($l3 + 96));
$l6 = (namespace\__loadI64($l3 + 112));
B33:
$l8 = (namespace\__loadI6432U($l3 + 192));
$l9 = $l5;
$l10 = $l7;
while (true) {
if ((++$__bloodpdfEngineTicks & 8191) === 0) namespace\__deadline();
if ((($l9 === 0))) { goto B54; }
$l11 = (($l8 >> 13) & 2251799813685247);
$t7 = namespace\__loadI64($l1 + 32);
if ((!(($l11 ^ \PHP_INT_MIN) < ($t7 ^ \PHP_INT_MIN)))) { goto B52; }
$l12 = $l8 & 8191;
$l13 = ((namespace\__loadI32($l1 + 24)) + (namespace\__mul32((($l11 & 0xFFFFFFFF)), 24))) & 0xFFFFFFFF;
$t10 = namespace\__loadI64($l13 + 8);
if ((!(($l12 ^ \PHP_INT_MIN) < ($t10 ^ \PHP_INT_MIN)))) { goto B53; }
namespace\__storeI3216($l10, (namespace\__loadI3216U((((namespace\__loadI32($l13)) + (((($l12 & 0xFFFFFFFF)) << (1 & 31)) & 0xFFFFFFFF)) & 0xFFFFFFFF))));
$l9 = (\is_int($v64 = $l9 + -1) ? $v64 : namespace\__add64($l9, -1));
$l8 = (\is_int($v64 = $l8 + 1) ? $v64 : namespace\__add64($l8, 1));
$l10 = ($l10 + 2) & 0xFFFFFFFF;
continue 1;
}
B54:
$l14 = 0;
$l15 = 0;
$l16 = 0;
$l11 = 0;
$l12 = 0;
if ((($l4 === 0))) { goto B51; }
$l16 = 0;
$l11 = 0;
$l12 = 0;
$l10 = (namespace\__loadI32($l3 + 196));
if ((($l10 === 4294967295))) { goto B51; }
namespace\f78(($l3 + 72) & 0xFFFFFFFF, 0, 0, 0, 8, $l5, 0, 1522653335);
$l9 = $l10;
$l12 = (namespace\__loadI64($l3 + 88));
$l8 = $l5;
$l16 = (namespace\__loadI32($l3 + 72));
$l10 = $l16;
while (true) {
if ((++$__bloodpdfEngineTicks & 8191) === 0) namespace\__deadline();
if (((((int)(($l8 === 0))) === 0))) { goto B102; }
$l11 = $l5;
goto B51;
B102:
namespace\__storeF64($l10, (F1326::run($l1, $l9)));
$l8 = (\is_int($v64 = $l8 + -1) ? $v64 : namespace\__add64($l8, -1));
$l9 = (\is_int($v64 = $l9 + 1) ? $v64 : namespace\__add64($l9, 1));
$l10 = ($l10 + 8) & 0xFFFFFFFF;
continue 1;
}
B53:
namespace\f48(12402652, 0);
namespace\__trap();
B52:
namespace\f48(12402652, 0);
namespace\__trap();
B51:
if (($addr = $l3 + 168) < 0 || $addr + 2 > $__bloodpdfEngineN) namespace\__oob($addr);
$l13 = (\unpack('v', $__bloodpdfEngineM, $addr)[1]);
if (($l13 & 4)) { goto B124; }
$l10 = 0;
$l8 = 0;
goto B123;
B124:
F2229::run(($l3 + 144) & 0xFFFFFFFF, $l1, ($l2 & 0xFFFFFFFF));
$l15 = 0;
$l10 = 0;
$l8 = 0;
if ((((namespace\__loadI328U($l3 + 144)) !== 1))) { goto B123; }
$l4 = (namespace\__loadI32($l3 + 148));
$l10 = 0;
$l9 = 0;
$l8 = (namespace\__loadI6416U($l3 + 152));
if ((($l8 === 0))) { goto B145; }
namespace\f78(($l3 + 48) & 0xFFFFFFFF, 0, 0, 0, 4, $l8, 0, 1522653335);
$l10 = (namespace\__loadI32($l3 + 48));
$l9 = (namespace\__loadI64($l3 + 64));
B145:
namespace\__store24($l3 + 120, $l9, 0, $l10);
$l10 = ($l4 << (2 & 31)) & 0xFFFFFFFF;
$l9 = $l4;
while (true) {
if ((++$__bloodpdfEngineTicks & 8191) === 0) namespace\__deadline();
if ((($l8 === 0))) { goto B162; }
$t31 = namespace\__loadI64($l1 + 128);
if ((!(($l9 ^ \PHP_INT_MIN) < ($t31 ^ \PHP_INT_MIN)))) { goto B122; }
$l17 = (namespace\__loadF32((((namespace\__loadI32($l1 + 120)) + $l10) & 0xFFFFFFFF)));
namespace\__storeF32((namespace\f74(($l3 + 120) & 0xFFFFFFFF, 4, 1522653335)), $l17);
$l8 = (\is_int($v64 = $l8 + -1) ? $v64 : namespace\__add64($l8, -1));
$l9 = (\is_int($v64 = $l9 + 1) ? $v64 : namespace\__add64($l9, 1));
$l10 = ($l10 + 4) & 0xFFFFFFFF;
continue 1;
}
B162:
$l8 = (namespace\__loadI64($l3 + 136));
$l14 = (namespace\__loadI64($l3 + 128));
$l10 = (namespace\__loadI32($l3 + 124));
$l15 = (namespace\__loadI32($l3 + 120));
B123:
if (($addr = $l3 + 166) < 0 || $addr + 2 > $__bloodpdfEngineN) namespace\__oob($addr);
$t40 = \unpack('v', $__bloodpdfEngineM, $addr)[1];
F2325::run(($l3 + 32) & 0xFFFFFFFF, $l1, $t40);
if (($addr = $l3 + 32) < 0 || $addr + 8 > $__bloodpdfEngineN) namespace\__oob($addr);
$l18 = (\unpack('e', $__bloodpdfEngineM, $addr)[1]);
if (($addr = $l3 + 40) < 0 || $addr + 8 > $__bloodpdfEngineN) namespace\__oob($addr);
$l19 = (\unpack('e', $__bloodpdfEngineM, $addr)[1]);
$l17 = (namespace\__loadF32($l3 + 156));
$l20 = (namespace\__loadF32($l3 + 184));
if (($addr = $l3 + 164) < 0 || $addr + 2 > $__bloodpdfEngineN) namespace\__oob($addr);
$l4 = (\unpack('v', $__bloodpdfEngineM, $addr)[1]);
F2228::run(($l3 + 8) & 0xFFFFFFFF, $l1, $l2);
if (($addr = $l3 + 8) < 0 || $addr + 4 > $__bloodpdfEngineN) namespace\__oob($addr);
$l1 = (\unpack('V', $__bloodpdfEngineM, $addr)[1]);
if (($addr = $l3 + 12) < 0 || $addr + 4 > $__bloodpdfEngineN) namespace\__oob($addr);
$l21 = (\unpack('V', $__bloodpdfEngineM, $addr)[1]);
if (($addr = $l3 + 16) < 0 || $addr + 8 > $__bloodpdfEngineN) namespace\__oob($addr);
$l9 = (\unpack('P', $__bloodpdfEngineM, $addr)[1]);
if (($addr = $l3 + 24) < 0 || $addr + 8 > $__bloodpdfEngineN) namespace\__oob($addr);
namespace\__storeI64($l0 + 136, (\unpack('P', $__bloodpdfEngineM, $addr)[1]));
namespace\__storeI64($l0 + 128, $l9);
namespace\__storeI32($l0 + 124, $l21);
namespace\__storeI32($l0 + 120, $l1);
$l22 = (namespace\__loadF32($l3 + 160));
$l23 = (namespace\__loadF32($l3 + 188));
namespace\__fill($__bloodpdfEngineM, $l0, 0, 120);
namespace\__storeI32($l0 + 280, $l4);
namespace\__storeF64($l0 + 216, $l20);
namespace\__storeF64($l0 + 232, $l17);
namespace\__storeF64($l0 + 256, $l23);
namespace\__storeF64($l0 + 248, $l19);
namespace\__storeF64($l0 + 240, $l18);
namespace\__store24($l0 + 144, $l6, $l5, $l7);
namespace\__storeI328($l0 + 299, 0);
namespace\__storeI328($l0 + 298, ($l13 >> (1 & 31)) & 1);
namespace\__storeI328($l0 + 297, $l13 & 1);
namespace\__store24($l0 + 168, $l12, $l11, $l16);
if (($addr = $l3 + 170) < 0 || $addr + 4 > $__bloodpdfEngineN) namespace\__oob($addr);
namespace\__storeI32($l0 + 293, (\unpack('V', $__bloodpdfEngineM, $addr)[1]));
if (($addr = $l3 + 200) < 0 || $addr + 4 > $__bloodpdfEngineN) namespace\__oob($addr);
namespace\__storeI32($l0 + 284, (\unpack('V', $__bloodpdfEngineM, $addr)[1]));
if (($addr = $l3 + 176) < 0 || $addr + 8 > $__bloodpdfEngineN) namespace\__oob($addr);
namespace\__storeF64($l0 + 224, (\unpack('e', $__bloodpdfEngineM, $addr)[1]));
if (($addr = $l3 + 174) < 0 || $addr + 1 > $__bloodpdfEngineN) namespace\__oob($addr);
$l1 = (\ord($__bloodpdfEngineM[$addr]));
namespace\__storeI328($l0 + 300, ($l13 >> (3 & 31)) & 1);
namespace\__storeI64($l0 + 208, $l8);
namespace\__storeI64($l0 + 200, $l14);
namespace\__storeI32($l0 + 196, $l10);
namespace\__storeI32($l0 + 192, $l15);
namespace\__storeI32($l0 + 289, 0);
namespace\__storeI328($l0 + 288, 0);
namespace\__storeI328($l0 + 303, ($l13 >> (4 & 31)) & 1);
namespace\__storeI3216($l0 + 301, 0);
namespace\__storeI64($l0 + 264, 0);
namespace\__storeF64($l0 + 272, $l22);
namespace\__storeI328($l0 + 304, $l1);
$__bloodpdfEngineG0 = ($l3 + 208) & 0xFFFFFFFF;
return;
B122:
namespace\f48(761326667, 90);
namespace\__trap();
}
}
