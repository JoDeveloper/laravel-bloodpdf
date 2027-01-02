<?php
namespace JoDeveloper\LaravelPdf\Generated\Engine;
final class F2133 {
public static function run($l0, $l1, $l2) {
global $__bloodpdfEngineTicks;
global $__bloodpdfEngineM, $__bloodpdfEngineN;
global $__bloodpdfEngineG0;
$l4 = 0;
$l5 = 0;
$l6 = 0;
$l7 = 0;
$l8 = 0;
$l3 = ($__bloodpdfEngineG0 - 192) & 0xFFFFFFFF;
$__bloodpdfEngineG0 = $l3;
if ((($l2 <= 15))) { goto B11; }
namespace\__storeI328($l0, 0);
goto B10;
B11:
namespace\f65(($l3 + 8) & 0xFFFFFFFF, $l1);
$l4 = (namespace\__loadI64($l3 + 24));
namespace\__storeI64($l3 + 184, $l4);
$l5 = (namespace\__loadI64($l3 + 16));
namespace\__storeI64($l3 + 176, $l5);
namespace\__storeI64($l3 + 168, (namespace\__loadI64($l3 + 8)));
if (((((($l4 < -6917529027641081856)) ? (((($l4 >> 56) & 255)) & 31) : $l5) !== 0))) { goto B26; }
if ((($l4 < 1))) { goto B29; }
namespace\f64(($l3 + 168) & 0xFFFFFFFF);
B29:
namespace\__storeI328($l0, 0);
goto B10;
B26:
namespace\__zero24($l3 + 144);
F1062::run(($l3 + 120) & 0xFFFFFFFF, ($l3 + 168) & 0xFFFFFFFF, 44);
if ((($l4 < 1))) { goto B41; }
namespace\f64(($l3 + 168) & 0xFFFFFFFF);
B41:
$l6 = (namespace\__loadI32($l3 + 120));
$l5 = (namespace\__loadI64($l3 + 128));
if ((($l5 !== 0))) { goto B48; }
$t10 = namespace\__loadI64($l3 + 136);
namespace\f315($l6, 0, $t10);
F2140::run(0, 0, 0);
namespace\__storeI328($l0, 0);
goto B10;
B48:
$l1 = ($l2 + 1) & 0xFFFFFFFF;
$l7 = ($l3 + 40) & 0xFFFFFFFF;
$l8 = (namespace\__loadI64($l3 + 136));
$l4 = $l5;
$l2 = $l6;
while (true) {
if ((++$__bloodpdfEngineTicks & 8191) === 0) namespace\__deadline();
if ((($l4 === 0))) { goto B67; }
F2121::run(($l3 + 32) & 0xFFFFFFFF, $l2, $l1);
if ((((namespace\__loadI328U($l3 + 32)) === 0))) { goto B65; }
if (((namespace\__loadI328U($l3 + 116)))) { goto B66; }
$t17 = namespace\f69(($l3 + 144) & 0xFFFFFFFF, 80, 2577038087);
namespace\__copy($__bloodpdfEngineM, $t17, $l7, 80);
$l4 = (\is_int($v64 = $l4 + -1) ? $v64 : namespace\__add64($l4, -1));
$l2 = ($l2 + 24) & 0xFFFFFFFF;
continue 1;
}
B67:
namespace\f315($l6, $l5, $l8);
namespace\__storeI328($l0, 1);
namespace\__storeI64($l0 + 8, (namespace\__loadI64($l3 + 144)));
namespace\__storeI64($l0 + 16, (namespace\__loadI64($l3 + 152)));
namespace\__storeI64($l0 + 24, (namespace\__loadI64($l3 + 160)));
goto B10;
B66:
F2137::run($l7);
namespace\f315($l6, $l5, $l8);
$t21 = namespace\__loadI32($l3 + 144);
$t22 = namespace\__loadI64($l3 + 152);
$t23 = namespace\__loadI64($l3 + 160);
F2140::run($t21, $t22, $t23);
namespace\__storeI328($l0, 0);
goto B10;
B65:
namespace\f315($l6, $l5, $l8);
$t24 = namespace\__loadI32($l3 + 144);
$t25 = namespace\__loadI64($l3 + 152);
$t26 = namespace\__loadI64($l3 + 160);
F2140::run($t24, $t25, $t26);
namespace\__storeI328($l0, 0);
B10:
$__bloodpdfEngineG0 = ($l3 + 192) & 0xFFFFFFFF;
}
}
