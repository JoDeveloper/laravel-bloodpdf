<?php
namespace JoDeveloper\LaravelPdf\Generated\Engine;
final class F349 {
public static function run($l0, $l1, $l2, $l3, $l4) {
global $__bloodpdfEngineTicks;
global $__bloodpdfEngineM, $__bloodpdfEngineN;
global $__bloodpdfEngineG0;
$l6 = 0.0;
$l7 = 0.0;
$l8 = 0.0;
$l9 = 0.0;
$l10 = 0;
$l11 = 0;
$l12 = 0;
$l13 = 0;
$l14 = 0;
$l15 = 0;
$l16 = 0;
$l17 = 0;
$l5 = ($__bloodpdfEngineG0 - 3712) & 0xFFFFFFFF;
$__bloodpdfEngineG0 = $l5;
namespace\__fill($__bloodpdfEngineM, ($l5 + 2616) & 0xFFFFFFFF, 0, 176);
namespace\__fill($__bloodpdfEngineM, ($l5 + 2272) & 0xFFFFFFFF, 0, 176);
namespace\__fill($__bloodpdfEngineM, ($l5 + 1928) & 0xFFFFFFFF, 0, 176);
$l6 = (namespace\__loadF64($l1 + 464));
namespace\__storeF64($l0 + 2024, $l6);
$l7 = (namespace\__loadF64($l1 + 472));
namespace\__storeF64($l0 + 2032, $l7);
$l8 = (namespace\__loadF64($l1 + 480));
namespace\__storeF64($l0 + 2040, $l8);
$l9 = (namespace\__loadF64($l1 + 496));
namespace\__storeF64($l0 + 2048, $l9);
namespace\__storeI64($l5 + 3688, 0);
namespace\__storeI64($l5 + 3696, 0);
namespace\__storeI64($l5 + 3704, 0);
namespace\f188(($l5 + 3688) & 0xFFFFFFFF, 1217848);
F722::run(($l5 + 3688) & 0xFFFFFFFF, $l6);
namespace\f188(($l5 + 3688) & 0xFFFFFFFF, 1217896);
F722::run(($l5 + 3688) & 0xFFFFFFFF, $l7);
namespace\f188(($l5 + 3688) & 0xFFFFFFFF, 1217944);
F722::run(($l5 + 3688) & 0xFFFFFFFF, $l8);
namespace\f188(($l5 + 3688) & 0xFFFFFFFF, 1217920);
F722::run(($l5 + 3688) & 0xFFFFFFFF, $l9);
namespace\f188(($l5 + 3688) & 0xFFFFFFFF, 1217800);
F265::run($l5, ($l5 + 3688) & 0xFFFFFFFF);
namespace\__storeI32($l5 + 1524, 0);
namespace\__storeI64($l5 + 1536, (namespace\__loadI64($l5 + 16)));
namespace\__storeI64($l5 + 1528, (namespace\__loadI64($l5 + 8)));
namespace\__storeI32($l5 + 1520, (namespace\__loadI32($l5)));
F723::run(($l5 + 3408) & 0xFFFFFFFF, ($l5 + 1520) & 0xFFFFFFFF);
if ((((namespace\__loadI64($l5 + 1536)) < 1))) { goto B53; }
namespace\f64(($l5 + 1520) & 0xFFFFFFFF);
B53:
$l1 = (F724::run(($l5 + 3408) & 0xFFFFFFFF, 1233280));
$l10 = (F724::run(($l5 + 3408) & 0xFFFFFFFF, 1233208));
F723::run(($l5 + 24) & 0xFFFFFFFF, ($l0 + 1880) & 0xFFFFFFFF);
namespace\__copy($__bloodpdfEngineM, ($l5 + 3128) & 0xFFFFFFFF, ($l5 + 24) & 0xFFFFFFFF, 280);
F723::run(($l5 + 24) & 0xFFFFFFFF, ($l0 + 1904) & 0xFFFFFFFF);
namespace\__copy($__bloodpdfEngineM, ($l5 + 2848) & 0xFFFFFFFF, ($l5 + 24) & 0xFFFFFFFF, 280);
F725::run(($l5 + 3408) & 0xFFFFFFFF, ($l5 + 3128) & 0xFFFFFFFF, $l1);
F725::run(($l5 + 3408) & 0xFFFFFFFF, ($l5 + 2848) & 0xFFFFFFFF, $l10);
$l11 = ($l0 + 1952) & 0xFFFFFFFF;
if ((((namespace\__loadI64($l0 + 1968)) === 0))) { goto B70; }
namespace\f85((namespace\__loadI6432U($l11)));
B70:
namespace\__zero24($l11);
$l1 = ($l0 + 1976) & 0xFFFFFFFF;
if ((((namespace\__loadI64($l0 + 1992)) === 0))) { goto B81; }
namespace\f85((namespace\__loadI6432U($l1)));
B81:
namespace\__zero24($l1);
$l12 = ($l0 + 1928) & 0xFFFFFFFF;
$l10 = ($l5 + 2824) & 0xFFFFFFFF;
$l13 = (namespace\__loadI64($l5 + 3560));
$l1 = 0;
while (true) {
if ((++$__bloodpdfEngineTicks & 8191) === 0) namespace\__deadline();
if ((($l13 === 0))) { goto B102; }
F726::run(($l5 + 2816) & 0xFFFFFFFF, ($l5 + 3408) & 0xFFFFFFFF, $l1, 1224360);
if ((((namespace\__loadI328U($l5 + 2816)) === 0))) { goto B98; }
$l14 = (namespace\__loadI64($l5 + 2840));
if (((((F727::run($l10, 1217824)) & 1) === 0))) { goto B111; }
if ((($l14 < 1))) { goto B115; }
namespace\f64($l10);
B115:
$l15 = (F728::run(($l5 + 3408) & 0xFFFFFFFF, $l1, 1245360));
$l16 = (namespace\f74($l11, 8, 1102528187));
namespace\__storeI328($l16 + 4, 0);
namespace\__storeI32($l16, $l15);
goto B98;
B111:
if (((F727::run($l10, 1217872)) & 1)) { goto B101; }
$l15 = (F727::run($l10, 1248000));
if ((($l14 >= 1))) { goto B100; }
goto B99;
B102:
namespace\__zero24($l5 + 2792);
namespace\__store24($l5 + 1496, 0, 490, 1049297);
F355::run(($l5 + 2616) & 0xFFFFFFFF, ($l5 + 1496) & 0xFFFFFFFF, 1000, $l6, $l7);
$l1 = (namespace\__loadI32($l5 + 2784));
namespace\__copy($__bloodpdfEngineM, ($l5 + 2448) & 0xFFFFFFFF, ($l5 + 2616) & 0xFFFFFFFF, 168);
$t32 = namespace\f74(($l5 + 2792) & 0xFFFFFFFF, 168, 1102528187);
namespace\__copy($__bloodpdfEngineM, $t32, ($l5 + 2448) & 0xFFFFFFFF, 168);
$l13 = (namespace\__loadI64($l5 + 3376));
$l10 = 0;
while (true) {
if ((++$__bloodpdfEngineTicks & 8191) === 0) namespace\__deadline();
if ((($l13 === 0))) { goto B153; }
$t35 = namespace\__loadI32($l5 + 3368);
F355::run(($l5 + 2272) & 0xFFFFFFFF, ($t35 + $l10) & 0xFFFFFFFF, $l1, $l6, $l7);
namespace\__copy($__bloodpdfEngineM, ($l5 + 2104) & 0xFFFFFFFF, ($l5 + 2272) & 0xFFFFFFFF, 168);
namespace\__fill($__bloodpdfEngineM, ($l5 + 2272) & 0xFFFFFFFF, 0, 168);
$l1 = (namespace\__loadI32($l5 + 2440));
$t37 = namespace\f74(($l5 + 2792) & 0xFFFFFFFF, 168, 1102528187);
namespace\__copy($__bloodpdfEngineM, $t37, ($l5 + 2104) & 0xFFFFFFFF, 168);
$l13 = (\is_int($v64 = $l13 + -1) ? $v64 : namespace\__add64($l13, -1));
$l10 = ($l10 + 24) & 0xFFFFFFFF;
continue 1;
}
B153:
F339::run(($l5 + 3128) & 0xFFFFFFFF);
$l13 = (namespace\__loadI64($l5 + 3096));
$l10 = 0;
while (true) {
if ((++$__bloodpdfEngineTicks & 8191) === 0) namespace\__deadline();
if ((($l13 === 0))) { goto B175; }
$t40 = namespace\__loadI32($l5 + 3088);
F355::run(($l5 + 1928) & 0xFFFFFFFF, ($t40 + $l10) & 0xFFFFFFFF, $l1, $l6, $l7);
namespace\__copy($__bloodpdfEngineM, ($l5 + 1760) & 0xFFFFFFFF, ($l5 + 1928) & 0xFFFFFFFF, 168);
namespace\__fill($__bloodpdfEngineM, ($l5 + 1928) & 0xFFFFFFFF, 0, 168);
$l1 = (namespace\__loadI32($l5 + 2096));
$t42 = namespace\f74(($l5 + 2792) & 0xFFFFFFFF, 168, 1102528187);
namespace\__copy($__bloodpdfEngineM, $t42, ($l5 + 1760) & 0xFFFFFFFF, 168);
$l13 = (\is_int($v64 = $l13 + -1) ? $v64 : namespace\__add64($l13, -1));
$l10 = ($l10 + 24) & 0xFFFFFFFF;
continue 1;
}
B175:
F339::run(($l5 + 2848) & 0xFFFFFFFF);
$l1 = (namespace\__loadI32($l5 + 2792));
$l13 = (namespace\__loadI64($l5 + 2800));
F356::run(($l5 + 1592) & 0xFFFFFFFF, $l1, $l13);
$t45 = namespace\__loadI64($l5 + 2808);
F357::run($l1, $l13, $t45);
if (((($l3 & 1) === 0))) { goto B201; }
$t47 = namespace\__loadI32($l5 + 1640);
$t48 = namespace\__loadI64($l5 + 1648);
F284::run(($l5 + 1568) & 0xFFFFFFFF, $l2, $t47, $t48);
$l14 = (namespace\__loadI64($l5 + 1576));
$l13 = $l14;
$l15 = (namespace\__loadI32($l5 + 1568));
$l1 = $l15;
while (true) {
if ((++$__bloodpdfEngineTicks & 8191) === 0) namespace\__deadline();
if ((($l13 === 0))) { goto B213; }
namespace\__storeI64($l5 + 1560, (namespace\__loadI64($l1 + 16)));
namespace\__storeI64($l5 + 1552, (namespace\__loadI64($l1 + 8)));
namespace\__storeI64($l5 + 1544, (namespace\__loadI64($l1)));
$l10 = (namespace\f74($l4, 24, 1102528187));
namespace\__storeI64($l10 + 16, (namespace\__loadI64($l5 + 1560)));
namespace\__storeI64($l10 + 8, (namespace\__loadI64($l5 + 1552)));
namespace\__storeI64($l10, (namespace\__loadI64($l5 + 1544)));
$l13 = (\is_int($v64 = $l13 + -1) ? $v64 : namespace\__add64($l13, -1));
$l1 = ($l1 + 24) & 0xFFFFFFFF;
continue 1;
}
B213:
$l13 = (namespace\__loadI64(0 + 1298840));
$l17 = $l13 & 4294967295;
namespace\__storeI64(0 + 1298840, ((($l17 === 4294967295)) ? 4294967295 : ((\is_int($v64 = $l17 + 1) ? $v64 : namespace\__add64($l17, 1)))) | ($l13 & -4294967296));
$l17 = (namespace\__loadI64($l5 + 1584));
namespace\f346($l15, ($l15) ? ((($l17 === 0)) ? $l14 : 0) : $l14, $l17);
namespace\__storeI6432(0 + 1298840, $l13);
B201:
F729::run(($l5 + 24) & 0xFFFFFFFF, ($l5 + 3408) & 0xFFFFFFFF, ($l5 + 1592) & 0xFFFFFFFF, $l6, $l7);
F361::run(($l5 + 1592) & 0xFFFFFFFF);
F340::run($l0);
namespace\__copy($__bloodpdfEngineM, $l0, ($l5 + 24) & 0xFFFFFFFF, 1472);
namespace\__copy($__bloodpdfEngineM, ($l5 + 24) & 0xFFFFFFFF, ($l5 + 3408) & 0xFFFFFFFF, 280);
$l1 = ($l0 + 1472) & 0xFFFFFFFF;
F339::run($l1);
namespace\__copy($__bloodpdfEngineM, $l1, ($l5 + 24) & 0xFFFFFFFF, 280);
$__bloodpdfEngineG0 = ($l5 + 3712) & 0xFFFFFFFF;
return;
B101:
if ((($l14 < 1))) { goto B257; }
namespace\f64($l10);
B257:
$l15 = (F728::run(($l5 + 3408) & 0xFFFFFFFF, $l1, 1245360));
$l16 = (namespace\f74($l11, 8, 1102528187));
namespace\__storeI328($l16 + 4, 1);
namespace\__storeI32($l16, $l15);
goto B98;
B100:
namespace\f64($l10);
B99:
if (((($l15 & 1) === 0))) { goto B98; }
$t65 = F728::run(($l5 + 3408) & 0xFFFFFFFF, $l1, $l12);
B98:
$l13 = (\is_int($v64 = $l13 + -1) ? $v64 : namespace\__add64($l13, -1));
$l1 = ($l1 + 1) & 0xFFFFFFFF;
continue 1;
}
}
}
