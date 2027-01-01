<?php
namespace JoDeveloper\LaravelPdf\Generated\Engine;
final class F2051 {
public static function run($l0, $l1, $l2) {
global $__bloodpdfEngineG0;
$l4 = 0;
$l5 = 0;
$l6 = 0;
$l7 = 0;
$l8 = 0;
$l9 = 0;
$l3 = ($__bloodpdfEngineG0 - 224) & 0xFFFFFFFF;
$__bloodpdfEngineG0 = $l3;
F1895::run(($l3 + 144) & 0xFFFFFFFF, $l0, $l1, 1234920);
if ((((namespace\__loadI328U($l3 + 144)) === 0))) { goto B11; }
namespace\__storeI64($l3 + 192, (namespace\__loadI64($l3 + 168)));
namespace\__storeI64($l3 + 184, (namespace\__loadI64($l3 + 160)));
namespace\__storeI64($l3 + 176, (namespace\__loadI64($l3 + 152)));
namespace\f65(($l3 + 48) & 0xFFFFFFFF, ($l3 + 176) & 0xFFFFFFFF);
$l4 = (namespace\__loadI64($l3 + 64));
namespace\__storeI64($l3 + 136, $l4);
$l5 = (namespace\__loadI64($l3 + 56));
namespace\__storeI64($l3 + 128, $l5);
namespace\__storeI64($l3 + 120, (namespace\__loadI64($l3 + 48)));
if ((((namespace\__loadI64($l3 + 192)) < 1))) { goto B30; }
namespace\f64(($l3 + 176) & 0xFFFFFFFF);
B30:
if (((((($l4 < -6917529027641081856)) ? (((($l4 >> 56) & 255)) & 31) : $l5) === 0))) { goto B38; }
$l6 = (namespace\__loadI64($l2 + 288));
if ((($l6 === 0))) { goto B41; }
$l7 = (namespace\__loadI32($l2 + 280));
if ((((namespace\__loadI64($l2 + 296)) === 0))) { goto B49; }
$l8 = 0;
goto B48;
B49:
namespace\__store24($l3 + 200, 0, $l6, $l7);
F2052::run(($l3 + 200) & 0xFFFFFFFF, $l6, $l6);
$l7 = (namespace\__loadI32($l3 + 200));
$l6 = (namespace\__loadI64($l3 + 208));
$l5 = (namespace\__loadI64($l3 + 216));
namespace\__store24($l2 + 280, $l5, $l6, $l7);
$l8 = (int)(($l5 === 0));
B48:
F2053::run($l7, ($l3 + 120) & 0xFFFFFFFF, $l1);
F873::run(($l3 + 24) & 0xFFFFFFFF, $l0, $l1);
$l5 = (namespace\__loadI64($l3 + 40));
namespace\__storeI64($l3 + 88, $l5);
namespace\__storeI64($l3 + 80, (namespace\__loadI64($l3 + 32)));
namespace\__storeI64($l3 + 72, (namespace\__loadI64($l3 + 24)));
F1744::run($l3, ($l3 + 72) & 0xFFFFFFFF);
namespace\__storeI32($l3 + 100, 0);
$l9 = (namespace\__loadI64($l3 + 16));
namespace\__storeI64($l3 + 112, $l9);
namespace\__storeI64($l3 + 104, (namespace\__loadI64($l3 + 8)));
namespace\__storeI32($l3 + 96, (namespace\__loadI32($l3)));
if ((($l5 < 1))) { goto B91; }
namespace\f64(($l3 + 72) & 0xFFFFFFFF);
B91:
$l0 = (namespace\f63(1228536, ($l3 + 96) & 0xFFFFFFFF));
if ((($l9 < 1))) { goto B98; }
namespace\f64(($l3 + 96) & 0xFFFFFFFF);
B98:
if ((($l0 >= 7))) { goto B103; }
$l5 = (namespace\__loadI64((($l0 << (3 & 31)) & 0xFFFFFFFF) + 1228984));
if ((!(($l5 ^ \PHP_INT_MIN) < ($l6 ^ \PHP_INT_MIN)))) { goto B37; }
$l0 = ($l5 & 0xFFFFFFFF);
if ((($l8 === 0))) { goto B111; }
namespace\__store24($l3 + 200, 0, $l6, $l7);
F2052::run(($l3 + 200) & 0xFFFFFFFF, $l6, $l6);
$l7 = (namespace\__loadI32($l3 + 200));
$l5 = (namespace\__loadI64($l3 + 208));
namespace\__store24($l2 + 280, (namespace\__loadI64($l3 + 216)), $l5, $l7);
B111:
F2053::run(($l7 + (($l0 << (7 & 31)) & 0xFFFFFFFF)) & 0xFFFFFFFF, ($l3 + 120) & 0xFFFFFFFF, $l1);
if ((($l4 >= 1))) { goto B36; }
goto B11;
B103:
if ((($l4 < 1))) { goto B11; }
goto B36;
B41:
namespace\f48(90041111, 15);
namespace\__trap();
B38:
if ((($l4 >= 1))) { goto B36; }
goto B11;
B37:
namespace\f48(90041111, 47);
namespace\__trap();
B36:
namespace\f64(($l3 + 120) & 0xFFFFFFFF);
B11:
$__bloodpdfEngineG0 = ($l3 + 224) & 0xFFFFFFFF;
}
}
