<?php
namespace JoDeveloper\LaravelPdf\Generated\Engine;
final class F166 {
public static function run($l0, $l1, $l2) {
global $__bloodpdfEngineM, $__bloodpdfEngineN;
global $__bloodpdfEngineG0;
$l6 = 0;
$l7 = 0;
$l8 = 0;
$l3 = ($__bloodpdfEngineG0 - 1040) & 0xFFFFFFFF;
$__bloodpdfEngineG0 = $l3;
$l4 = (namespace\__loadI32(0 + 1299592));
$l5 = (namespace\__loadI64(0 + 1298000));
F57::run(($l3 + 16) & 0xFFFFFFFF, (int)(($l4 === 0)), $l5);
$l6 = (namespace\__loadI64(0 + 1299360));
namespace\__storeI64($l3 + 8, $l6);
if ((($l6 === 0))) { goto B15; }
namespace\__storeI64(0 + 1299360, 0);
B15:
if (((($l2 >= 0x80000000 ? $l2 - 0x100000000 : $l2) < namespace\__s32(0)))) { goto B23; }
$l6 = $l2;
if ((!namespace\__ltu64(((\is_int($v64 = $l1 + $l6) ? $v64 : namespace\__add64($l1, $l6))), 4294967296))) { goto B23; }
if (($l1)) { goto B29; }
if (($l2)) { goto B22; }
B29:
F167::run(($l3 + 552) & 0xFFFFFFFF, $l0);
$l2 = 4294967295;
if ((((namespace\__loadI328U($l3 + 552)) === 0))) { goto B20; }
$l7 = ((($l3 + 552) & 0xFFFFFFFF) + 8) & 0xFFFFFFFF;
namespace\__copy($__bloodpdfEngineM, ($l3 + 216) & 0xFFFFFFFF, $l7, 336);
namespace\__storeI64($l3 + 1032, 0);
F168::run(($l3 + 896) & 0xFFFFFFFF, $l1, $l6, ($l3 + 1032) & 0xFFFFFFFF, 0, 128);
$l8 = ((($l3 + 896) & 0xFFFFFFFF) + 8) & 0xFFFFFFFF;
if (((namespace\__loadI328U($l3 + 896)))) { goto B46; }
namespace\__copy($__bloodpdfEngineM, ($l3 + 976) & 0xFFFFFFFF, $l8, 56);
$t12 = namespace\__loadI64($l3 + 1032);
F169::run(($l3 + 896) & 0xFFFFFFFF, $l1, $l6, $t12);
$l1 = ($l3 + 120) & 0xFFFFFFFF;
if (((namespace\__loadI328U($l3 + 896)))) { goto B45; }
namespace\__copy($__bloodpdfEngineM, $l1, ($l3 + 976) & 0xFFFFFFFF, 56);
namespace\__copy($__bloodpdfEngineM, ($l3 + 896) & 0xFFFFFFFF, $l1, 56);
F170::run(($l3 + 192) & 0xFFFFFFFF, ($l3 + 896) & 0xFFFFFFFF);
if ((((namespace\__loadI328U($l3 + 896)) < 2))) { goto B60; }
namespace\f171(($l3 + 896) & 0xFFFFFFFF);
B60:
$l1 = ($l3 + 520) & 0xFFFFFFFF;
if ((((namespace\__loadI64($l3 + 536)) === 0))) { goto B67; }
namespace\f80((namespace\__loadI6432U($l3 + 520)));
B67:
namespace\__storeI64($l1 + 16, (namespace\__loadI64($l3 + 208)));
namespace\__storeI64($l1 + 8, (namespace\__loadI64($l3 + 200)));
namespace\__storeI64($l1, (namespace\__loadI64($l3 + 192)));
$l2 = (namespace\__loadI32($l3 + 528));
F172::run($l0, ($l3 + 216) & 0xFFFFFFFF);
goto B20;
B46:
namespace\__copy($__bloodpdfEngineM, ($l3 + 120) & 0xFFFFFFFF, $l8, 72);
goto B21;
B45:
namespace\__copy($__bloodpdfEngineM, $l1, ($l3 + 904) & 0xFFFFFFFF, 72);
if ((((namespace\__loadI328U($l3 + 976)) < 2))) { goto B21; }
namespace\f171(($l3 + 976) & 0xFFFFFFFF);
goto B21;
B23:
F51::run(1856425150, 4294967295);
namespace\__trap();
B22:
F51::run(1856425150, 4294967295);
namespace\__trap();
B21:
namespace\__copy($__bloodpdfEngineM, ($l3 + 896) & 0xFFFFFFFF, ($l3 + 120) & 0xFFFFFFFF, 72);
F173::run($l7);
F174::run(($l3 + 896) & 0xFFFFFFFF);
B20:
if ((((namespace\__loadI32(0 + 1299592)) === 0))) { goto B105; }
if (((namespace\__loadI32(0 + 1297992)))) { goto B110; }
namespace\__storeI64(0 + 1298000, $l5);
goto B109;
B110:
F55::run($l5);
B109:
if (($l4)) { goto B105; }
F56::run();
B105:
F58::run(($l3 + 16) & 0xFFFFFFFF);
$t31 = namespace\__loadI64(0 + 1299360);
$l0 = (namespace\__loadI64($l3 + 8));
if ((($t31 === $l0))) { goto B124; }
namespace\__storeI64(0 + 1299360, $l0);
B124:
$__bloodpdfEngineG0 = ($l3 + 1040) & 0xFFFFFFFF;
return $l2;
}
}
