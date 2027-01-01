<?php
namespace JoDeveloper\LaravelPdf\Generated\Engine;
final class F2471 {
public static function run($l0, $l1, $l2, $l3) {
global $__bloodpdfEngineTicks;
global $__bloodpdfEngineG0;
$l6 = 0;
$l7 = 0;
$l8 = 0;
$l9 = 0;
$l10 = 0;
$l11 = 0;
$l4 = ($__bloodpdfEngineG0 - 128) & 0xFFFFFFFF;
$__bloodpdfEngineG0 = $l4;
$l5 = ($l4 + 80) & 0xFFFFFFFF;
while (true) {
if ((++$__bloodpdfEngineTicks & 8191) === 0) namespace\__deadline();
$l6 = ((namespace\__loadI32($l2 + 364)) + 1) & 0xFFFFFFFF;
if ((($l6 === 0))) { goto B17; }
namespace\__storeI32($l2 + 364, $l6);
F873::run(($l4 + 24) & 0xFFFFFFFF, $l0, $l1);
$l7 = (namespace\__loadI64($l4 + 40));
namespace\__storeI64($l4 + 64, $l7);
namespace\__storeI64($l4 + 56, (namespace\__loadI64($l4 + 32)));
namespace\__storeI64($l4 + 48, (namespace\__loadI64($l4 + 24)));
F1744::run($l4, ($l4 + 48) & 0xFFFFFFFF);
$l8 = (namespace\__loadI64($l4 + 16));
$l9 = (namespace\__loadI64($l4 + 8));
$l10 = (namespace\__loadI32($l4));
if ((($l7 < 1))) { goto B38; }
namespace\f64(($l4 + 48) & 0xFFFFFFFF);
B38:
namespace\__storeI32($l4 + 108, 0);
namespace\__storeI32($l4 + 104, $l10);
namespace\__storeI64($l4 + 120, $l8);
namespace\__storeI64($l4 + 112, $l9);
$l11 = (int)(($l8 < -6917529027641081856));
$l9 = ($l11) ? (((($l8 >> 56) & 255)) & 31) : $l9;
if ((($l9 !== 4))) { goto B51; }
if ((((namespace\__loadI32((($l11) ? (($l4 + 104) & 0xFFFFFFFF) : $l10))) === 1954047348))) { goto B49; }
if ((($l6 > 65536))) { goto B49; }
if ((($l3 > 16))) { goto B50; }
goto B16;
B51:
if ((($l6 > 65536))) { goto B49; }
if ((($l3 <= 16))) { goto B47; }
B50:
$l1 = 0;
if ((($l8 >= 1))) { goto B48; }
goto B12;
B49:
$l1 = 1;
if ((($l8 < 1))) { goto B12; }
B48:
namespace\f64(($l4 + 104) & 0xFFFFFFFF);
goto B12;
B47:
if ((($l9 !== 3))) { goto B16; }
$l6 = (int)(((namespace\f21(($l11) ? (($l4 + 104) & 0xFFFFFFFF) : $l10, 1057758, 3)) === 0));
goto B15;
B17:
namespace\f45(1746388189, 4);
namespace\__trap();
B16:
$l6 = 0;
B15:
if ((($l8 < 1))) { goto B93; }
namespace\f64(($l4 + 104) & 0xFFFFFFFF);
B93:
if ((($l6 === 0))) { goto B98; }
F1918::run(($l4 + 72) & 0xFFFFFFFF, $l0, $l1);
$l1 = 0;
if ((((namespace\__loadI328U($l4 + 72)) === 0))) { goto B12; }
$l9 = (namespace\__loadI64($l4 + 96));
$l8 = (F1564::run($l0, $l2, 0, $l5));
if ((($l9 < 1))) { goto B110; }
namespace\f64($l5);
B110:
if (((($l8 & 255) !== 1))) { goto B12; }
$l3 = ($l3 + 1) & 0xFFFFFFFF;
$l1 = (((($l8 >> 32) & 4294967295)) & 0xFFFFFFFF);
continue 1;
B98:
break;
}
$l6 = 4294967295;
$l8 = (namespace\__loadI64($l0 + 152));
if ((!(($l1 ^ \PHP_INT_MIN) < ($l8 ^ \PHP_INT_MIN)))) { goto B124; }
$l6 = (namespace\__loadI32((((((namespace\__loadI32($l0 + 144)) + ((($l1 * 28) & 0xFFFFFFFF))) & 0xFFFFFFFF) + 4) & 0xFFFFFFFF)));
B124:
$l10 = ($l3 + 1) & 0xFFFFFFFF;
while (true) {
if ((++$__bloodpdfEngineTicks & 8191) === 0) namespace\__deadline();
if ((($l6 !== 4294967295))) { goto B136; }
$l1 = 0;
goto B12;
B136:
if ((!(($l6 ^ \PHP_INT_MIN) < ($l8 ^ \PHP_INT_MIN)))) { goto B142; }
$l3 = ((namespace\__loadI32($l0 + 144)) + ((($l6 * 28) & 0xFFFFFFFF))) & 0xFFFFFFFF;
if ((((namespace\__loadI328U((($l3 + 26) & 0xFFFFFFFF))) !== 1))) { goto B145; }
$l1 = 1;
if (((F2471::run($l0, $l6, $l2, $l10)) & 1)) { goto B12; }
B145:
$l6 = (namespace\__loadI32((($l3 + 8) & 0xFFFFFFFF)));
continue 1;
B142:
break;
}
namespace\f48(1746388189, 74);
namespace\__trap();
B12:
$__bloodpdfEngineG0 = ($l4 + 128) & 0xFFFFFFFF;
return $l1;
}
}
