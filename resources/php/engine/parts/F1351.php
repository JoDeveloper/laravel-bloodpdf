<?php
namespace JoDeveloper\LaravelPdf\Generated\Engine;
final class F1351 {
public static function run($l0, $l1, $l2, $l3) {
global $__bloodpdfEngineTicks;
global $__bloodpdfEngineM, $__bloodpdfEngineN;
global $__bloodpdfEngineG0;
$l8 = 0;
$l9 = 0;
$l10 = 0;
$l11 = 0;
$l4 = ($__bloodpdfEngineG0 - 192) & 0xFFFFFFFF;
$__bloodpdfEngineG0 = $l4;
$l5 = 0;
$l6 = (namespace\__loadI64($l1 + 16));
$t1 = namespace\__loadI64($l1 + 8);
$l7 = (($l6 < -6917529027641081856)) ? (((($l6 >> 56) & 255)) & 31) : $t1;
if ((($l7 !== 0))) { goto B11; }
$l8 = 0;
$l9 = 1097352;
$l7 = 0;
goto B10;
B11:
$t3 = $l2 & 255;
if ($t3 === 0) { goto B29; } elseif ($t3 === 1) { goto B29; } elseif ($t3 === 2) { goto B28; } elseif ($t3 === 3) { goto B28; } elseif ($t3 === 4) { goto B27; } else { goto B28; }
B29:
$l10 = 0;
$l5 = $l7;
$t4 = namespace\__loadI32($l1);
$l8 = (($l6 < -6917529027641081856)) ? $l1 : $t4;
$l9 = $l8;
while (true) {
if ((++$__bloodpdfEngineTicks & 8191) === 0) namespace\__deadline();
if ((($l5 === 0))) { goto B38; }
if (($addr = $l9) < 0 || $addr + 1 > $__bloodpdfEngineN) namespace\__oob($addr);
$l2 = ((\ord($__bloodpdfEngineM[$addr])) + 4294967287) & 0xFFFFFFFF;
if ((($l2 <= 23))) { goto B44; }
$l10 = 0;
goto B43;
B44:
if ((($l2 === 23))) { goto B53; }
$l10 = 0;
if ((((((1 << ($l2 & 31)) & 0xFFFFFFFF) & 27) === 0))) { goto B43; }
goto B23;
B53:
$l2 = $l10 & 1;
$l10 = 1;
if (($l2)) { goto B23; }
B43:
$l5 = (\is_int($v64 = $l5 + -1) ? $v64 : namespace\__add64($l5, -1));
$l9 = ($l9 + 1) & 0xFFFFFFFF;
continue 1;
}
B38:
$l7 = (namespace\__loadI64($l1 + 16));
namespace\__storeI64($l4 + 88, $l7);
namespace\__storeI64($l4 + 80, (namespace\__loadI64($l1 + 8)));
namespace\__storeI64($l4 + 72, (namespace\__loadI64($l1)));
if ((($l7 > 0))) { goto B79; }
if ((($l7 !== -5764607523034234880))) { goto B78; }
B79:
namespace\f73(($l4 + 72) & 0xFFFFFFFF);
$l7 = (namespace\__loadI64($l4 + 88));
B78:
$l5 = (namespace\__loadI64($l4 + 80));
$l8 = (namespace\__loadI32($l4 + 76));
$l9 = (namespace\__loadI32($l4 + 72));
goto B10;
B28:
$l5 = $l7;
$t20 = namespace\__loadI32($l1);
$l10 = (($l6 < -6917529027641081856)) ? $l1 : $t20;
$l8 = $l10;
while (true) {
if ((++$__bloodpdfEngineTicks & 8191) === 0) namespace\__deadline();
if ((($l5 === 0))) { goto B102; }
$l5 = (\is_int($v64 = $l5 + -1) ? $v64 : namespace\__add64($l5, -1));
$l9 = (namespace\__loadI328U($l8));
$l8 = ($l8 + 1) & 0xFFFFFFFF;
if (((($l9 & 251) !== 9))) { continue 1; }
break;
}
namespace\f97(($l4 + 144) & 0xFFFFFFFF, $l7);
$l8 = (1 << (($l2 & 255) & 31)) & 0xFFFFFFFF;
if (($l8 & 44)) { goto B101; }
if (((($l8 & 3) === 0))) { goto B26; }
goto B25;
B102:
$l7 = (namespace\__loadI64($l1 + 16));
namespace\__storeI64($l4 + 64, $l7);
namespace\__storeI64($l4 + 56, (namespace\__loadI64($l1 + 8)));
namespace\__storeI64($l4 + 48, (namespace\__loadI64($l1)));
if ((($l7 > 0))) { goto B131; }
if ((($l7 !== -5764607523034234880))) { goto B130; }
B131:
namespace\f73(($l4 + 48) & 0xFFFFFFFF);
$l7 = (namespace\__loadI64($l4 + 64));
B130:
$l5 = (namespace\__loadI64($l4 + 56));
$l8 = (namespace\__loadI32($l4 + 52));
$l9 = (namespace\__loadI32($l4 + 48));
goto B10;
B101:
$l11 = 0;
$l5 = 0;
if ((($l3 <= (0.0)))) { goto B151; }
$l5 = namespace\__sat_u64((F1251::run($l3)));
B151:
namespace\__storeI64($l4 + 136, 0);
namespace\__storeI64($l4 + 128, $l7);
namespace\__storeI32($l4 + 120, $l10);
$l8 = 0;
while (true) {
if ((++$__bloodpdfEngineTicks & 8191) === 0) namespace\__deadline();
$l9 = (F719::run(($l4 + 120) & 0xFFFFFFFF));
$t38 = ($l9 + 4294967287) & 0xFFFFFFFF;
if ($t38 === 0) { goto B166; } elseif ($t38 === 1) { goto B167; } elseif ($t38 === 2) { goto B163; } elseif ($t38 === 3) { goto B163; } elseif ($t38 === 4) { goto B168; } else { goto B165; }
B168:
namespace\f99(($l4 + 144) & 0xFFFFFFFF, 10);
$l8 = 1;
$l11 = 0;
continue 1;
B167:
$l9 = $l8 & 1;
$l8 = 0;
if (($l9)) { continue 1; }
namespace\f99(($l4 + 144) & 0xFFFFFFFF, 10);
$l8 = 0;
$l11 = 0;
continue 1;
B166:
$l8 = 0;
if ((($l5 === 0))) { continue 1; }
$l6 = namespace\__sub64($l5, (namespace\__remu64($l11, $l5)));
$l7 = 0;
while (true) {
if ((++$__bloodpdfEngineTicks & 8191) === 0) namespace\__deadline();
if ((!(($l7 ^ \PHP_INT_MIN) < ($l6 ^ \PHP_INT_MIN)))) { goto B193; }
namespace\f99(($l4 + 144) & 0xFFFFFFFF, 32);
$l7 = (\is_int($v64 = $l7 + 1) ? $v64 : namespace\__add64($l7, 1));
continue 1;
}
B193:
$l7 = (\is_int($v64 = $l11 + $l6) ? $v64 : namespace\__add64($l11, $l6));
if (((($l7 ^ \PHP_INT_MIN) < ($l11 ^ \PHP_INT_MIN)))) { goto B164; }
$l8 = 0;
$l11 = $l7;
continue 1;
B165:
if ((($l9 !== 1114112))) { goto B163; }
goto B25;
B164:
namespace\f45(823519814, 245);
namespace\__trap();
B163:
F1030::run(($l4 + 144) & 0xFFFFFFFF, $l9);
$l11 = (\is_int($v64 = $l11 + 1) ? $v64 : namespace\__add64($l11, 1));
if ((($l11 === 0))) { goto B24; }
$l8 = 0;
continue 1;
}
B27:
namespace\f97(($l4 + 144) & 0xFFFFFFFF, $l7);
$t45 = namespace\__loadI32($l1);
$l10 = (($l6 < -6917529027641081856)) ? $l1 : $t45;
B26:
namespace\__storeI64($l4 + 112, 0);
namespace\__storeI64($l4 + 104, $l7);
namespace\__storeI32($l4 + 96, $l10);
$l9 = 0;
while (true) {
if ((++$__bloodpdfEngineTicks & 8191) === 0) namespace\__deadline();
$l8 = 0;
while (true) {
if ((++$__bloodpdfEngineTicks & 8191) === 0) namespace\__deadline();
$l2 = (F719::run(($l4 + 96) & 0xFFFFFFFF));
$t47 = ($l2 + 4294967287) & 0xFFFFFFFF;
if ($t47 === 0) { goto B238; } elseif ($t47 === 1) { goto B239; } elseif ($t47 === 2) { goto B241; } elseif ($t47 === 3) { goto B238; } elseif ($t47 === 4) { goto B240; } else { goto B242; }
B242:
if ((($l2 === 32))) { goto B238; }
if ((($l2 === 1114112))) { goto B25; }
B241:
F1030::run(($l4 + 144) & 0xFFFFFFFF, $l2);
$l9 = 0;
continue 2;
B240:
namespace\f99(($l4 + 144) & 0xFFFFFFFF, 10);
$l9 = 1;
$l8 = 1;
continue 1;
B239:
$l8 = 1;
$l2 = $l9 & 1;
$l9 = 0;
if (($l2)) { continue 1; }
namespace\f99(($l4 + 144) & 0xFFFFFFFF, 10);
$l9 = 0;
continue 1;
B238:
$l2 = $l8 & 1;
$l9 = 0;
$l8 = 1;
if (($l2)) { continue 1; }
namespace\f99(($l4 + 144) & 0xFFFFFFFF, 32);
$l9 = 0;
$l8 = 1;
continue 1;
}
break;
}
B25:
F264::run($l4, ($l4 + 144) & 0xFFFFFFFF);
$l7 = (namespace\__loadI64($l4 + 16));
$l5 = (namespace\__loadI64($l4 + 8));
$l8 = (namespace\__loadI32($l4 + 4));
$l9 = (namespace\__loadI32($l4));
goto B10;
B24:
namespace\f45(823519814, 259);
namespace\__trap();
B23:
namespace\f97(($l4 + 168) & 0xFFFFFFFF, $l7);
$l1 = 0;
while (true) {
if ((++$__bloodpdfEngineTicks & 8191) === 0) namespace\__deadline();
if ((($l7 === 0))) { goto B300; }
$l9 = 0;
$l2 = (namespace\__loadI328U($l8));
$l10 = ($l2 + 4294967287) & 0xFFFFFFFF;
if ((($l10 > 23))) { goto B307; }
if ((((((1 << ($l10 & 31)) & 0xFFFFFFFF) & 8388635) === 0))) { goto B307; }
$l9 = 1;
$l2 = 32;
if (($l1 & 1)) { goto B306; }
B307:
namespace\f99(($l4 + 168) & 0xFFFFFFFF, $l2);
B306:
$l7 = (\is_int($v64 = $l7 + -1) ? $v64 : namespace\__add64($l7, -1));
$l8 = ($l8 + 1) & 0xFFFFFFFF;
$l1 = $l9;
continue 1;
}
B300:
F264::run(($l4 + 24) & 0xFFFFFFFF, ($l4 + 168) & 0xFFFFFFFF);
$l7 = (namespace\__loadI64($l4 + 40));
$l5 = (namespace\__loadI64($l4 + 32));
$l8 = (namespace\__loadI32($l4 + 28));
$l9 = (namespace\__loadI32($l4 + 24));
B10:
namespace\__storeI32($l0, $l9);
namespace\__storeI32($l0 + 4, $l8);
namespace\__storeI64($l0 + 8, $l5);
namespace\__storeI64($l0 + 16, $l7);
$__bloodpdfEngineG0 = ($l4 + 192) & 0xFFFFFFFF;
}
}
