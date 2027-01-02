<?php
namespace JoDeveloper\LaravelPdf\Generated\Engine;
final class F1835 {
public static function run($l0, $l1, $l2, $l3, $l4, $l5) {
global $__bloodpdfEngineTicks;
global $__bloodpdfEngineM, $__bloodpdfEngineN;
global $__bloodpdfEngineG0;
$l7 = 0;
$l8 = 0;
$l9 = 0;
$l10 = 0;
$l6 = ($__bloodpdfEngineG0 - 448) & 0xFFFFFFFF;
$__bloodpdfEngineG0 = $l6;
if ((((namespace\__loadI64((($l4 + 168) & 0xFFFFFFFF))) !== 0))) { goto B10; }
if (((((int)(((namespace\__loadI64($l4 + 240)) === 0))) === 0))) { goto B10; }
namespace\__storeI328($l0, 0);
goto B9;
B10:
$l7 = ($l0 + 8) & 0xFFFFFFFF;
F1038::run(($l6 + 280) & 0xFFFFFFFF, $l4, $l5);
if (((namespace\__loadI328U($l6 + 280)))) { goto B25; }
goto B24;
B25:
namespace\__copy($__bloodpdfEngineM, ($l6 + 368) & 0xFFFFFFFF, ($l6 + 288) & 0xFFFFFFFF, 80);
if ((((namespace\__loadI328U($l6 + 440)) !== 1))) { goto B22; }
$l8 = $l3;
while (true) {
if ((++$__bloodpdfEngineTicks & 8191) === 0) namespace\__deadline();
$l9 = $l8;
if ((($l9 === 4294967295))) { goto B40; }
F1836::run(($l6 + 168) & 0xFFFFFFFF, $l4, $l9, $l5);
if ((((namespace\__loadI328U($l6 + 168)) === 0))) { goto B45; }
F1010::run(($l6 + 368) & 0xFFFFFFFF);
$l2 = (namespace\__loadI64($l6 + 192));
namespace\__storeI64($l6 + 216, $l2);
$l10 = (namespace\__loadI64($l6 + 184));
namespace\__storeI64($l6 + 208, $l10);
namespace\__storeI64($l6 + 200, (namespace\__loadI64($l6 + 176)));
$l9 = ($l6 + 176) & 0xFFFFFFFF;
$l3 = (int)(($l2 < -6917529027641081856));
if ((((($l3) ? (((($l2 >> 56) & 255)) & 31) : $l10) !== 19))) { goto B60; }
$t15 = namespace\__loadI32($l6 + 200);
if ((((namespace\f21(($l3) ? (($l6 + 200) & 0xFFFFFFFF) : $t15, 1061126, 19)) === 0))) { goto B59; }
B60:
namespace\__storeI328($l0, 1);
namespace\__storeI64($l7, (namespace\__loadI64($l9)));
namespace\__storeI64($l7 + 8, (namespace\__loadI64($l9 + 8)));
namespace\__storeI64($l7 + 16, (namespace\__loadI64($l9 + 16)));
goto B9;
B59:
if ((($l2 < 1))) { goto B78; }
namespace\f64($l9);
B78:
namespace\__storeI328($l0, 0);
goto B9;
B45:
if ((($l9 === $l3))) { goto B39; }
goto B38;
B40:
if ((((namespace\__loadI328U($l6 + 441)) !== 1))) { goto B90; }
F1837::run(($l6 + 8) & 0xFFFFFFFF, ($l6 + 368) & 0xFFFFFFFF);
$l9 = (namespace\__loadI32($l6 + 8));
$l3 = (namespace\__loadI32($l6 + 12));
$l2 = (namespace\__loadI64($l6 + 16));
namespace\__storeI64($l0 + 24, (namespace\__loadI64($l6 + 24)));
namespace\__storeI64($l0 + 16, $l2);
namespace\__storeI32($l0 + 12, $l3);
namespace\__storeI32($l0 + 8, $l9);
F1010::run(($l6 + 368) & 0xFFFFFFFF);
namespace\__storeI328($l0, 1);
goto B9;
B90:
F1010::run(($l6 + 368) & 0xFFFFFFFF);
namespace\__storeI328($l0, 0);
goto B9;
B39:
if ((((namespace\__loadI328U($l4 + 128)) === 0))) { goto B38; }
$t31 = namespace\__loadI32($l4 + 136);
$l10 = (namespace\__loadI64($l4 + 144));
F1834::run(($l6 + 112) & 0xFFFFFFFF, (($l10 === 0)) ? 1299584 : $t31, $l10, $l5);
if ((((namespace\__loadI328U($l6 + 112)) === 0))) { goto B38; }
F1010::run(($l6 + 368) & 0xFFFFFFFF);
$l2 = (namespace\__loadI64($l6 + 136));
namespace\__storeI64($l6 + 160, $l2);
$l10 = (namespace\__loadI64($l6 + 128));
namespace\__storeI64($l6 + 152, $l10);
namespace\__storeI64($l6 + 144, (namespace\__loadI64($l6 + 120)));
$l9 = ($l6 + 120) & 0xFFFFFFFF;
$l3 = (int)(($l2 < -6917529027641081856));
if ((((($l3) ? (((($l2 >> 56) & 255)) & 31) : $l10) !== 19))) { goto B23; }
$t39 = namespace\__loadI32($l6 + 144);
if (((namespace\f21(($l3) ? (($l6 + 144) & 0xFFFFFFFF) : $t39, 1061126, 19)))) { goto B23; }
if ((($l2 < 1))) { goto B141; }
namespace\f64($l9);
B141:
namespace\__storeI328($l0, 0);
goto B9;
B38:
$l8 = 4294967295;
if ((!(($l9 ^ \PHP_INT_MIN) < ($l2 ^ \PHP_INT_MIN)))) { continue 1; }
$l8 = (namespace\__loadI32((($l1 + ((($l9 * 28) & 0xFFFFFFFF))) & 0xFFFFFFFF)));
continue 1;
}
B24:
while (true) {
if ((++$__bloodpdfEngineTicks & 8191) === 0) namespace\__deadline();
$l9 = $l3;
if ((($l9 === 4294967295))) { goto B157; }
F1836::run(($l6 + 56) & 0xFFFFFFFF, $l4, $l9, $l5);
if (((namespace\__loadI328U($l6 + 56)))) { goto B165; }
$l3 = 4294967295;
if (((($l9 ^ \PHP_INT_MIN) < ($l2 ^ \PHP_INT_MIN)))) { goto B164; }
continue 1;
B165:
$l2 = (namespace\__loadI64($l6 + 80));
namespace\__storeI64($l6 + 104, $l2);
$l10 = (namespace\__loadI64($l6 + 72));
namespace\__storeI64($l6 + 96, $l10);
namespace\__storeI64($l6 + 88, (namespace\__loadI64($l6 + 64)));
$l9 = ($l6 + 64) & 0xFFFFFFFF;
$l3 = (int)(($l2 < -6917529027641081856));
if ((((($l3) ? (((($l2 >> 56) & 255)) & 31) : $l10) !== 19))) { goto B183; }
$t53 = namespace\__loadI32($l6 + 88);
if (((namespace\f21(($l3) ? (($l6 + 88) & 0xFFFFFFFF) : $t53, 1061126, 19)))) { goto B183; }
if ((($l2 < 1))) { goto B191; }
namespace\f64($l9);
B191:
namespace\__storeI328($l0, 0);
goto B9;
B183:
namespace\__storeI328($l0, 1);
namespace\__storeI64($l7, (namespace\__loadI64($l9)));
namespace\__storeI64($l7 + 8, (namespace\__loadI64($l9 + 8)));
namespace\__storeI64($l7 + 16, (namespace\__loadI64($l9 + 16)));
goto B9;
B164:
$l3 = (namespace\__loadI32((($l1 + ((($l9 * 28) & 0xFFFFFFFF))) & 0xFFFFFFFF)));
continue 1;
}
B157:
namespace\__storeI328($l0, 0);
goto B9;
B23:
namespace\__storeI328($l0, 1);
namespace\__storeI64($l7, (namespace\__loadI64($l9)));
namespace\__storeI64($l7 + 8, (namespace\__loadI64($l9 + 8)));
namespace\__storeI64($l7 + 16, (namespace\__loadI64($l9 + 16)));
goto B9;
B22:
if (((namespace\__loadI328U($l4 + 276)))) { goto B226; }
F1836::run(($l6 + 224) & 0xFFFFFFFF, $l4, $l3, $l5);
if ((((namespace\__loadI328U($l6 + 224)) === 0))) { goto B226; }
$l2 = (namespace\__loadI64($l6 + 248));
namespace\__storeI64($l6 + 272, $l2);
$l10 = (namespace\__loadI64($l6 + 240));
namespace\__storeI64($l6 + 264, $l10);
namespace\__storeI64($l6 + 256, (namespace\__loadI64($l6 + 232)));
$l9 = ($l6 + 232) & 0xFFFFFFFF;
$l3 = (int)(($l2 < -6917529027641081856));
if ((((($l3) ? (((($l2 >> 56) & 255)) & 31) : $l10) !== 19))) { goto B225; }
$t72 = namespace\__loadI32($l6 + 256);
if (((namespace\f21(($l3) ? (($l6 + 256) & 0xFFFFFFFF) : $t72, 1061126, 19)))) { goto B225; }
if ((($l2 < 1))) { goto B226; }
namespace\f64($l9);
B226:
if ((((namespace\__loadI328U($l6 + 441)) !== 1))) { goto B254; }
F1837::run(($l6 + 32) & 0xFFFFFFFF, ($l6 + 368) & 0xFFFFFFFF);
$l9 = (namespace\__loadI32($l6 + 32));
$l3 = (namespace\__loadI32($l6 + 36));
$l2 = (namespace\__loadI64($l6 + 40));
namespace\__storeI64($l0 + 24, (namespace\__loadI64($l6 + 48)));
namespace\__storeI64($l0 + 16, $l2);
namespace\__storeI32($l0 + 12, $l3);
namespace\__storeI32($l0 + 8, $l9);
F1010::run(($l6 + 368) & 0xFFFFFFFF);
namespace\__storeI328($l0, 1);
goto B9;
B254:
F1010::run(($l6 + 368) & 0xFFFFFFFF);
namespace\__storeI328($l0, 0);
goto B9;
B225:
F1010::run(($l6 + 368) & 0xFFFFFFFF);
namespace\__storeI328($l0, 1);
namespace\__storeI64($l7, (namespace\__loadI64($l9)));
namespace\__storeI64($l7 + 8, (namespace\__loadI64($l9 + 8)));
namespace\__storeI64($l7 + 16, (namespace\__loadI64($l9 + 16)));
B9:
$__bloodpdfEngineG0 = ($l6 + 448) & 0xFFFFFFFF;
}
}
