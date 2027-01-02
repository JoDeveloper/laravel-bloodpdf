<?php
namespace JoDeveloper\LaravelPdf\Generated\Engine;
final class F2116 {
public static function run($l0, $l1, $l2, $l3) {
global $__bloodpdfEngineTicks;
global $__bloodpdfEngineG0;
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
$l16 = 0.0;
$l17 = 0.0;
$l18 = 0.0;
$l19 = 0.0;
$l20 = 0.0;
$l21 = 0.0;
$l22 = 0.0;
$l23 = 0.0;
$l24 = 0.0;
$l25 = 0.0;
$l4 = ($__bloodpdfEngineG0 - 112) & 0xFFFFFFFF;
$__bloodpdfEngineG0 = $l4;
$l5 = 0;
namespace\__zero24($l4 + 40);
namespace\__storeI64($l4 + 32, 0);
$t0 = namespace\__loadI64($l0 + 1168);
if ((!(($l1 ^ \PHP_INT_MIN) < ($t0 ^ \PHP_INT_MIN)))) { goto B30; }
$t2 = namespace\__loadI64($l0 + 1216);
if ((!(($l1 ^ \PHP_INT_MIN) < ($t2 ^ \PHP_INT_MIN)))) { goto B30; }
$l6 = ((namespace\__loadI32($l2)) + 48) & 0xFFFFFFFF;
$l7 = (namespace\__loadI64($l2 + 8));
$l8 = ($l1 & 0xFFFFFFFF);
$l9 = -1;
while (true) {
if ((++$__bloodpdfEngineTicks & 8191) === 0) namespace\__deadline();
$l9 = (\is_int($v64 = $l9 + 1) ? $v64 : namespace\__add64($l9, 1));
if ((($l7 === $l9))) { goto B43; }
$l10 = (namespace\__loadI32($l6));
$l11 = ($l6 + 80) & 0xFFFFFFFF;
$l6 = $l11;
if ((($l10 !== $l8))) { continue 1; }
break;
}
$l5 = ((namespace\__loadI648U((($l11 + 4294967168) & 0xFFFFFFFF) + 76)) << (8 & 63)) | 1;
goto B30;
B43:
if ((((253 ^ \PHP_INT_MIN) < ($l7 ^ \PHP_INT_MIN)))) { goto B30; }
$l6 = (namespace\__loadI3216U((((namespace\__loadI32($l0 + 1160)) + (($l8 << (1 & 31)) & 0xFFFFFFFF)) & 0xFFFFFFFF)));
if ((($l6 !== 65535))) { goto B64; }
$l5 = 0;
$l11 = 0;
$l12 = 0;
$l13 = 0;
goto B63;
B64:
$l10 = (namespace\__loadI3216U($l0 + 768));
if ((($l10 === 0))) { goto B77; }
namespace\__zero24($l4 + 64);
if (((F2118::run($l0, $l6, 0.0, 0.0, namespace\__fdiv((1000.0), ((float)$l10)), 1.0, 0.0, 0.0, -1.0, 0, ($l4 + 64) & 0xFFFFFFFF)) & 1)) { goto B76; }
if ((((namespace\__loadI64($l4 + 80)) === 0))) { goto B77; }
namespace\f80((namespace\__loadI6432U($l4 + 64)));
B77:
$l5 = 0;
goto B30;
B76:
$l13 = (namespace\__loadI64($l4 + 80));
$l5 = (namespace\__loadI64($l4 + 72));
$l12 = (namespace\__loadI32($l4 + 68));
$l11 = (namespace\__loadI32($l4 + 64));
B63:
$l14 = (namespace\__loadI64($l3));
$l9 = (\is_int($v64 = $l14 + $l5) ? $v64 : namespace\__add64($l14, $l5));
if (((($l9 ^ \PHP_INT_MIN) < ($l14 ^ \PHP_INT_MIN)))) { goto B109; }
namespace\__storeI64($l3, $l9);
if (((($l9 ^ \PHP_INT_MIN) < (65537 ^ \PHP_INT_MIN)))) { goto B116; }
$l5 = 0;
if ((($l13 === 0))) { goto B30; }
namespace\f80($l11);
goto B30;
B116:
$t29 = namespace\__loadI64($l0 + 1192);
if ((!(($l1 ^ \PHP_INT_MIN) < ($t29 ^ \PHP_INT_MIN)))) { goto B108; }
$l10 = (namespace\__loadI3216U((((namespace\__loadI32($l0 + 1184)) + (($l8 << (1 & 31)) & 0xFFFFFFFF)) & 0xFFFFFFFF)));
$t33 = $l10;
$l10 = (int)(($l10 !== 65535));
$l15 = ($l10) ? $t33 : 0;
if ((($l6 === 65535))) { goto B134; }
if (($l10)) { goto B134; }
$l15 = (F733::run($l0, $l6));
B134:
$l6 = (int)(($l5 === 0));
if ((($l6 === 0))) { goto B143; }
$l9 = 0;
$l1 = 0;
goto B142;
B143:
$l10 = ((($l6) ? 1299584 : $l11) + 4294967240) & 0xFFFFFFFF;
$l16 = 1000000000.0;
$l17 = -1000000000.0;
$l9 = 0;
$l18 = -1000000000.0;
$l19 = 1000000000.0;
while (true) {
if ((++$__bloodpdfEngineTicks & 8191) === 0) namespace\__deadline();
$l20 = $l17;
while (true) {
if ((++$__bloodpdfEngineTicks & 8191) === 0) namespace\__deadline();
$l6 = ($l10 + (namespace\__mul32((($l9 & 0xFFFFFFFF)), 56))) & 0xFFFFFFFF;
while (true) {
if ((++$__bloodpdfEngineTicks & 8191) === 0) namespace\__deadline();
if ((($l5 === $l9))) { goto B160; }
$l9 = (\is_int($v64 = $l9 + 1) ? $v64 : namespace\__add64($l9, 1));
$l6 = ($l6 + 56) & 0xFFFFFFFF;
$t40 = (namespace\__loadI328U($l6));
if ($t40 === 0) { goto B170; } elseif ($t40 === 1) { goto B170; } elseif ($t40 === 2) { goto B164; } elseif ($t40 === 3) { continue 1; } else { goto B170; }
B170:
break;
}
$l17 = (namespace\__loadF64($l6 + 16));
$l16 = (($l17 < $l16)) ? $l17 : $l16;
$l21 = (namespace\__loadF64($l6 + 8));
$l18 = (($l21 > $l18)) ? $l21 : $l18;
$l19 = (($l21 < $l19)) ? $l21 : $l19;
if ((($l17 > $l20))) { continue 2; }
continue 1;
B164:
break;
}
$l22 = (namespace\__loadF64($l6 + 48));
$l17 = (namespace\__loadF64($l6 + 32));
$l21 = (namespace\__loadF64($l6 + 16));
$l16 = (($l21 < $l16)) ? $l21 : $l16;
$l16 = (($l17 < $l16)) ? $l17 : $l16;
$l16 = (($l22 < $l16)) ? $l22 : $l16;
$l23 = (namespace\__loadF64($l6 + 40));
$l24 = (namespace\__loadF64($l6 + 24));
$l25 = (namespace\__loadF64($l6 + 8));
$l18 = (($l25 > $l18)) ? $l25 : $l18;
$l18 = (($l24 > $l18)) ? $l24 : $l18;
$l18 = (($l23 > $l18)) ? $l23 : $l18;
$l19 = (($l25 < $l19)) ? $l25 : $l19;
$l19 = (($l24 < $l19)) ? $l24 : $l19;
$l19 = (($l23 < $l19)) ? $l23 : $l19;
$l21 = (($l21 > $l20)) ? $l21 : $l20;
$l17 = (($l17 > $l21)) ? $l17 : $l21;
if (((((int)(($l22 > $l17))) === 0))) { continue 1; }
$l17 = $l22;
continue 1;
B160:
break;
}
$l9 = 0;
$l1 = 0;
if ((($l19 > $l18))) { goto B142; }
$l1 = (((namespace\__sat_s32((\ceil(($l20 + (64.0))))))) << (32 & 63)) | ((namespace\__sat_s32((\ceil(($l18 + (64.0)))))));
$l9 = (((namespace\__sat_s32((\floor(($l16 + (-64.0))))))) << (32 & 63)) | ((namespace\__sat_s32((\floor(($l19 + (-64.0)))))));
B142:
$l10 = ($l7 & 0xFFFFFFFF);
$l6 = (namespace\__loadI32((((namespace\__loadI32($l0 + 1208)) + (($l8 << (2 & 31)) & 0xFFFFFFFF)) & 0xFFFFFFFF)));
if (($l6)) { goto B229; }
$l6 = ((namespace\__loadI328U($l0 + 1611))) ? 8203 : 0;
B229:
$l3 = ($l10 + 1) & 0xFFFFFFFF;
$l10 = ($l4 + 40) & 0xFFFFFFFF;
if ((((($l6 + 1) & 0xFFFFFFFF) > 1))) { goto B240; }
namespace\__storeI64($l4 + 44, 0);
namespace\__storeI32($l4 + 40, 1098293);
namespace\__storeI64($l4 + 52, 0);
goto B107;
B240:
if (((($l6 & 3221225472) !== 1073741824))) { goto B248; }
$t58 = namespace\__loadI64($l0 + 1336);
$l6 = $l6 & 1073741823;
if ((!(($l6 ^ \PHP_INT_MIN) < ($t58 ^ \PHP_INT_MIN)))) { goto B251; }
$l6 = ((namespace\__loadI32($l0 + 1328)) + ((($l6 * 24) & 0xFFFFFFFF))) & 0xFFFFFFFF;
namespace\__storeI64($l10 + 16, (namespace\__loadI64($l6 + 16)));
namespace\__storeI64($l10 + 8, (namespace\__loadI64($l6 + 8)));
namespace\__storeI64($l10, (namespace\__loadI64($l6)));
$l0 = 0;
$l7 = (namespace\__loadI64($l4 + 56));
if ((($l7 > 0))) { goto B265; }
if ((($l7 !== -5764607523034234880))) { goto B106; }
B265:
namespace\f115($l10);
goto B106;
B251:
namespace\__storeI64($l4 + 44, 0);
namespace\__storeI32($l4 + 40, 1098293);
namespace\__storeI64($l4 + 52, 0);
goto B107;
B248:
if (((($l6 >= 0x80000000 ? $l6 - 0x100000000 : $l6) > namespace\__s32(4294967295)))) { goto B281; }
namespace\__zero24($l4 + 88);
F2119::run(($l4 + 88) & 0xFFFFFFFF, ($l6 >> (15 & 31)) & 32767);
F2119::run(($l4 + 88) & 0xFFFFFFFF, $l6 & 32767);
F734::run(($l4 + 8) & 0xFFFFFFFF, ($l4 + 88) & 0xFFFFFFFF);
$l0 = 0;
namespace\__storeI32($l4 + 44, 0);
namespace\__storeI64($l4 + 56, (namespace\__loadI64($l4 + 24)));
namespace\__storeI64($l4 + 48, (namespace\__loadI64($l4 + 16)));
namespace\__storeI32($l4 + 40, (namespace\__loadI32($l4 + 8)));
goto B106;
B281:
namespace\__storeI64($l4 + 44, 0);
namespace\__storeI32($l4 + 40, 1098293);
namespace\__storeI64($l4 + 52, 0);
namespace\__storeI32($l4 + 60, 0);
$l0 = (($l6 < 1114112)) ? $l6 : 0;
goto B106;
B109:
namespace\f45(1330070139, 75);
namespace\__trap();
B108:
namespace\f48(1330070139, 87);
namespace\__trap();
B107:
$l0 = 0;
namespace\__storeI32($l4 + 60, 0);
B106:
$l6 = (namespace\f249($l2, 80, 2660140279));
namespace\__storeI328($l6 + 76, $l3);
namespace\__storeI32($l6 + 48, $l8);
namespace\__storeI64($l6 + 64, $l1);
namespace\__storeI64($l6 + 56, $l9);
namespace\__storeI32($l6 + 52, $l15 & 65535);
namespace\__storeI32($l6 + 72, $l0);
namespace\__storeI64($l6 + 16, $l13);
namespace\__storeI64($l6 + 8, $l5);
namespace\__storeI32($l6 + 4, $l12);
namespace\__storeI32($l6, $l11);
namespace\__storeI64($l6 + 24, (namespace\__loadI64($l10)));
namespace\__storeI64($l6 + 32, (namespace\__loadI64($l10 + 8)));
namespace\__storeI64($l6 + 40, (namespace\__loadI64($l10 + 16)));
$t75 = namespace\__loadI64($l2 + 8);
namespace\__storeI64($l2 + 8, (\is_int($v64 = $t75 + 1) ? $v64 : namespace\__add64($t75, 1)));
$l5 = (($l3 & 255) << (8 & 63)) | 1;
B30:
$__bloodpdfEngineG0 = ($l4 + 112) & 0xFFFFFFFF;
return $l5;
}
}
