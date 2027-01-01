<?php
namespace JoDeveloper\LaravelPdf\Generated\Engine;
final class F2061 {
public static function run($l0, $l1) {
global $__bloodpdfEngineG0;
$l3 = 0;
$l4 = 0;
$l5 = 0;
$l6 = 0.0;
$l7 = 0;
$l2 = ($__bloodpdfEngineG0 - 192) & 0xFFFFFFFF;
$__bloodpdfEngineG0 = $l2;
namespace\f65(($l2 + 48) & 0xFFFFFFFF, $l1);
$l3 = (namespace\__loadI64($l2 + 64));
namespace\__storeI64($l2 + 184, $l3);
$l4 = (namespace\__loadI64($l2 + 56));
namespace\__storeI64($l2 + 176, $l4);
namespace\__storeI32($l2 + 172, (namespace\__loadI32($l2 + 52)));
$l1 = (namespace\__loadI32($l2 + 48));
namespace\__storeI32($l2 + 168, $l1);
$l5 = 0;
$l4 = (($l3 < -6917529027641081856)) ? (((($l3 >> 56) & 255)) & 31) : $l4;
if ((($l4 !== 0))) { goto B25; }
if ((($l3 < 1))) { goto B24; }
namespace\f64(($l2 + 168) & 0xFFFFFFFF);
goto B24;
B25:
F1885::run(($l2 + 144) & 0xFFFFFFFF, ($l2 + 168) & 0xFFFFFFFF, 0);
if ((((namespace\__loadI328U($l2 + 144)) === 1))) { goto B23; }
$l5 = 0;
if ((($l3 < 1))) { goto B24; }
namespace\f64(($l2 + 168) & 0xFFFFFFFF);
B24:
$l3 = 0;
goto B22;
B23:
$l5 = (namespace\__loadI64($l2 + 160));
$l6 = (namespace\__loadF64($l2 + 152));
namespace\__storeI32($l2 + 76, 0);
namespace\__storeI64($l2 + 88, (($l3 === 0)) ? 0 : -5764607523034234880);
namespace\__storeI32($l2 + 72, (($l3 < -6917529027641081856)) ? (($l2 + 168) & 0xFFFFFFFF) : $l1);
namespace\__storeI64($l2 + 80, $l4);
if ((!(($l4 ^ \PHP_INT_MIN) < ($l5 ^ \PHP_INT_MIN)))) { goto B54; }
namespace\f48(742123190, 18);
namespace\__trap();
B54:
namespace\f581(($l2 + 24) & 0xFFFFFFFF, ($l2 + 72) & 0xFFFFFFFF, $l5, $l4, 1, 1484246381);
namespace\__storeI64($l2 + 112, (namespace\__loadI64($l2 + 40)));
namespace\__storeI64($l2 + 104, (namespace\__loadI64($l2 + 32)));
namespace\__storeI64($l2 + 96, (namespace\__loadI64($l2 + 24)));
namespace\f65($l2, ($l2 + 96) & 0xFFFFFFFF);
$l3 = (namespace\__loadI64($l2 + 16));
$l5 = (namespace\__loadI64($l2 + 8));
$l7 = (namespace\__loadI32($l2 + 4));
$l1 = (namespace\__loadI32($l2));
if ((((namespace\__loadI64($l2 + 184)) < 1))) { goto B76; }
namespace\f64(($l2 + 168) & 0xFFFFFFFF);
B76:
namespace\__storeI32($l2 + 124, $l7);
namespace\__storeI32($l2 + 120, $l1);
namespace\__storeI64($l2 + 136, $l3);
namespace\__storeI64($l2 + 128, $l5);
$l7 = (int)(($l3 < -6917529027641081856));
$l4 = ($l7) ? (((($l3 >> 56) & 255)) & 31) : $l5;
if ((($l4 !== 1))) { goto B87; }
if ((((namespace\__loadI328U((($l7) ? (($l2 + 120) & 0xFFFFFFFF) : $l1))) !== 37))) { goto B87; }
if ((($l3 < 1))) { goto B95; }
namespace\f64(($l2 + 120) & 0xFFFFFFFF);
B95:
$l6 = namespace\__fdiv($l6, (100.0));
goto B86;
B87:
if ((($l3 < 1))) { goto B103; }
namespace\f64(($l2 + 120) & 0xFFFFFFFF);
B103:
$l5 = 0;
$l3 = 0;
if (((((int)(($l4 === 0))) === 0))) { goto B22; }
B86:
$t27 = namespace\f374($l6, 0.0, 1.0);
$l3 = \unpack('q', \pack('e', $t27))[1];
$l5 = 1;
B22:
namespace\__storeI64($l0 + 8, $l3);
namespace\__storeI64($l0, $l5);
$__bloodpdfEngineG0 = ($l2 + 192) & 0xFFFFFFFF;
}
}
