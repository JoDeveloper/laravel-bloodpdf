<?php
namespace JoDeveloper\LaravelPdf\Generated\Engine;
final class F2220 {
public static function run($l0, $l1) {
global $__bloodpdfEngineTicks;
global $__bloodpdfEngineG0;
$l3 = 0;
$l4 = 0;
$l5 = 0;
$l6 = 0;
$l7 = 0;
$l8 = 0;
$l9 = 0;
$l2 = ($__bloodpdfEngineG0 - 128) & 0xFFFFFFFF;
$__bloodpdfEngineG0 = $l2;
if (((((F2218::run($l1)) & 1) === 0))) { goto B13; }
F1062::run($l0, $l1, 44);
goto B12;
B13:
namespace\__zero24($l2 + 104);
F1062::run(($l2 + 80) & 0xFFFFFFFF, $l1, 47);
$l3 = (namespace\__loadI32($l2 + 80));
$l4 = (namespace\__loadI64($l2 + 88));
if ((($l4 === 0))) { goto B27; }
namespace\f968(($l2 + 56) & 0xFFFFFFFF, $l3);
$l5 = (namespace\__loadI64($l2 + 64));
$l6 = $l5;
$l7 = (namespace\__loadI32($l2 + 56));
$l1 = $l7;
while (true) {
if ((++$__bloodpdfEngineTicks & 8191) === 0) namespace\__deadline();
if ((($l6 === 0))) { goto B39; }
namespace\__storeI64($l2 + 48, (namespace\__loadI64($l1 + 16)));
namespace\__storeI64($l2 + 40, (namespace\__loadI64($l1 + 8)));
namespace\__storeI64($l2 + 32, (namespace\__loadI64($l1)));
$l8 = (namespace\f69(($l2 + 104) & 0xFFFFFFFF, 24, 2464895189));
namespace\__storeI64($l8 + 16, (namespace\__loadI64($l2 + 48)));
namespace\__storeI64($l8 + 8, (namespace\__loadI64($l2 + 40)));
namespace\__storeI64($l8, (namespace\__loadI64($l2 + 32)));
$l6 = (\is_int($v64 = $l6 + -1) ? $v64 : namespace\__add64($l6, -1));
$l1 = ($l1 + 24) & 0xFFFFFFFF;
continue 1;
}
B39:
$l6 = (namespace\__loadI64(0 + 1299352));
$l9 = $l6 & 4294967295;
namespace\__storeI64(0 + 1299352, ((($l9 === 4294967295)) ? 4294967295 : ((\is_int($v64 = $l9 + 1) ? $v64 : namespace\__add64($l9, 1)))) | ($l6 & -4294967296));
$l9 = (namespace\__loadI64($l2 + 72));
namespace\f315($l7, ($l7) ? ((($l9 === 0)) ? $l5 : 0) : $l5, $l9);
namespace\__storeI6432(0 + 1299352, $l6);
if ((($l4 === 1))) { goto B71; }
$l6 = (namespace\__loadI64((($l3 + 40) & 0xFFFFFFFF)));
namespace\__storeI64($l2 + 24, $l6);
namespace\__storeI64($l2 + 16, (namespace\__loadI64((($l3 + 32) & 0xFFFFFFFF))));
namespace\__storeI64($l2 + 8, (namespace\__loadI64((($l3 + 24) & 0xFFFFFFFF))));
if ((($l6 > 0))) { goto B82; }
if ((($l6 !== -5764607523034234880))) { goto B81; }
B82:
namespace\f115(($l2 + 8) & 0xFFFFFFFF);
B81:
$t23 = namespace\__loadI64($l2 + 96);
namespace\f315($l3, $l4, $t23);
$l1 = (namespace\f69(($l2 + 104) & 0xFFFFFFFF, 24, 2464895189));
namespace\__storeI64($l1 + 16, (namespace\__loadI64($l2 + 24)));
namespace\__storeI64($l1 + 8, (namespace\__loadI64($l2 + 16)));
namespace\__storeI64($l1, (namespace\__loadI64($l2 + 8)));
goto B26;
B71:
$t28 = namespace\__loadI64($l2 + 96);
namespace\f315($l3, 1, $t28);
goto B26;
B27:
$t29 = namespace\__loadI64($l2 + 96);
namespace\f315($l3, 0, $t29);
B26:
namespace\__storeI64($l0 + 16, (namespace\__loadI64($l2 + 120)));
namespace\__storeI64($l0 + 8, (namespace\__loadI64($l2 + 112)));
namespace\__storeI64($l0, (namespace\__loadI64($l2 + 104)));
B12:
$__bloodpdfEngineG0 = ($l2 + 128) & 0xFFFFFFFF;
}
}
