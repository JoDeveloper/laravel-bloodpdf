<?php
namespace JoDeveloper\LaravelPdf\Generated\Engine;
final class F328 {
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
$l5 = ($__bloodpdfEngineG0 - 4736) & 0xFFFFFFFF;
$__bloodpdfEngineG0 = $l5;
namespace\__fill($__bloodpdfEngineM, ($l5 + 3640) & 0xFFFFFFFF, 0, 176);
namespace\__fill($__bloodpdfEngineM, ($l5 + 3296) & 0xFFFFFFFF, 0, 176);
namespace\__fill($__bloodpdfEngineM, ($l5 + 2952) & 0xFFFFFFFF, 0, 176);
$l6 = (namespace\__loadF64($l1 + 464));
namespace\__storeF64($l0 + 3048, $l6);
$l7 = (namespace\__loadF64($l1 + 472));
namespace\__storeF64($l0 + 3056, $l7);
$l8 = (namespace\__loadF64($l1 + 480));
namespace\__storeF64($l0 + 3064, $l8);
$l9 = (namespace\__loadF64($l1 + 496));
namespace\__storeF64($l0 + 3072, $l9);
namespace\__storeI64($l5 + 4712, 0);
namespace\__storeI64($l5 + 4720, 0);
namespace\__storeI64($l5 + 4728, 0);
namespace\f188(($l5 + 4712) & 0xFFFFFFFF, 1218168);
F716::run(($l5 + 4712) & 0xFFFFFFFF, $l6);
namespace\f188(($l5 + 4712) & 0xFFFFFFFF, 1218216);
F716::run(($l5 + 4712) & 0xFFFFFFFF, $l7);
namespace\f188(($l5 + 4712) & 0xFFFFFFFF, 1218264);
F716::run(($l5 + 4712) & 0xFFFFFFFF, $l8);
namespace\f188(($l5 + 4712) & 0xFFFFFFFF, 1218240);
F716::run(($l5 + 4712) & 0xFFFFFFFF, $l9);
namespace\f188(($l5 + 4712) & 0xFFFFFFFF, 1218120);
F709::run($l5, ($l5 + 4712) & 0xFFFFFFFF);
namespace\__storeI32($l5 + 2548, 0);
namespace\__storeI64($l5 + 2560, (namespace\__loadI64($l5 + 16)));
namespace\__storeI64($l5 + 2552, (namespace\__loadI64($l5 + 8)));
namespace\__storeI32($l5 + 2544, (namespace\__loadI32($l5)));
F717::run(($l5 + 4432) & 0xFFFFFFFF, ($l5 + 2544) & 0xFFFFFFFF);
if ((((namespace\__loadI64($l5 + 2560)) < 1))) { goto B53; }
namespace\f64(($l5 + 2544) & 0xFFFFFFFF);
B53:
$l1 = (F718::run(($l5 + 4432) & 0xFFFFFFFF, 1233600));
$l10 = (F718::run(($l5 + 4432) & 0xFFFFFFFF, 1233528));
F717::run(($l5 + 24) & 0xFFFFFFFF, ($l0 + 2904) & 0xFFFFFFFF);
namespace\__copy($__bloodpdfEngineM, ($l5 + 4152) & 0xFFFFFFFF, ($l5 + 24) & 0xFFFFFFFF, 280);
F717::run(($l5 + 24) & 0xFFFFFFFF, ($l0 + 2928) & 0xFFFFFFFF);
namespace\__copy($__bloodpdfEngineM, ($l5 + 3872) & 0xFFFFFFFF, ($l5 + 24) & 0xFFFFFFFF, 280);
F719::run(($l5 + 4432) & 0xFFFFFFFF, ($l5 + 4152) & 0xFFFFFFFF, $l1);
F719::run(($l5 + 4432) & 0xFFFFFFFF, ($l5 + 3872) & 0xFFFFFFFF, $l10);
$l11 = ($l0 + 2976) & 0xFFFFFFFF;
if ((((namespace\__loadI64($l0 + 2992)) === 0))) { goto B70; }
namespace\f85((namespace\__loadI6432U($l11)));
B70:
namespace\__zero24($l11);
$l1 = ($l0 + 3000) & 0xFFFFFFFF;
if ((((namespace\__loadI64($l0 + 3016)) === 0))) { goto B81; }
namespace\f85((namespace\__loadI6432U($l1)));
B81:
namespace\__zero24($l1);
$l12 = ($l0 + 2952) & 0xFFFFFFFF;
$l10 = ($l5 + 3848) & 0xFFFFFFFF;
$l13 = (namespace\__loadI64($l5 + 4584));
$l1 = 0;
while (true) {
if ((++$__bloodpdfEngineTicks & 8191) === 0) namespace\__deadline();
if ((($l13 === 0))) { goto B102; }
F720::run(($l5 + 3840) & 0xFFFFFFFF, ($l5 + 4432) & 0xFFFFFFFF, $l1, 1224656);
if ((((namespace\__loadI328U($l5 + 3840)) === 0))) { goto B98; }
$l14 = (namespace\__loadI64($l5 + 3864));
if (((((F721::run($l10, 1218144)) & 1) === 0))) { goto B111; }
if ((($l14 < 1))) { goto B115; }
namespace\f64($l10);
B115:
$l15 = (F722::run(($l5 + 4432) & 0xFFFFFFFF, $l1, 1245680));
$l16 = (namespace\f74($l11, 8, 1102528187));
namespace\__storeI328($l16 + 4, 0);
namespace\__storeI32($l16, $l15);
goto B98;
B111:
if (((F721::run($l10, 1218192)) & 1)) { goto B101; }
$l15 = (F721::run($l10, 1248320));
if ((($l14 >= 1))) { goto B100; }
goto B99;
B102:
namespace\__zero24($l5 + 3816);
namespace\__store24($l5 + 2520, 0, 490, 1049297);
F334::run(($l5 + 3640) & 0xFFFFFFFF, ($l5 + 2520) & 0xFFFFFFFF, 1000, $l6, $l7);
$l1 = (namespace\__loadI32($l5 + 3808));
namespace\__copy($__bloodpdfEngineM, ($l5 + 3472) & 0xFFFFFFFF, ($l5 + 3640) & 0xFFFFFFFF, 168);
$t32 = namespace\f74(($l5 + 3816) & 0xFFFFFFFF, 168, 1102528187);
namespace\__copy($__bloodpdfEngineM, $t32, ($l5 + 3472) & 0xFFFFFFFF, 168);
$l13 = (namespace\__loadI64($l5 + 4400));
$l10 = 0;
while (true) {
if ((++$__bloodpdfEngineTicks & 8191) === 0) namespace\__deadline();
if ((($l13 === 0))) { goto B153; }
$t35 = namespace\__loadI32($l5 + 4392);
F334::run(($l5 + 3296) & 0xFFFFFFFF, ($t35 + $l10) & 0xFFFFFFFF, $l1, $l6, $l7);
namespace\__copy($__bloodpdfEngineM, ($l5 + 3128) & 0xFFFFFFFF, ($l5 + 3296) & 0xFFFFFFFF, 168);
namespace\__fill($__bloodpdfEngineM, ($l5 + 3296) & 0xFFFFFFFF, 0, 168);
$l1 = (namespace\__loadI32($l5 + 3464));
$t37 = namespace\f74(($l5 + 3816) & 0xFFFFFFFF, 168, 1102528187);
namespace\__copy($__bloodpdfEngineM, $t37, ($l5 + 3128) & 0xFFFFFFFF, 168);
$l13 = (\is_int($v64 = $l13 + -1) ? $v64 : namespace\__add64($l13, -1));
$l10 = ($l10 + 24) & 0xFFFFFFFF;
continue 1;
}
B153:
F318::run(($l5 + 4152) & 0xFFFFFFFF);
$l13 = (namespace\__loadI64($l5 + 4120));
$l10 = 0;
while (true) {
if ((++$__bloodpdfEngineTicks & 8191) === 0) namespace\__deadline();
if ((($l13 === 0))) { goto B175; }
$t40 = namespace\__loadI32($l5 + 4112);
F334::run(($l5 + 2952) & 0xFFFFFFFF, ($t40 + $l10) & 0xFFFFFFFF, $l1, $l6, $l7);
namespace\__copy($__bloodpdfEngineM, ($l5 + 2784) & 0xFFFFFFFF, ($l5 + 2952) & 0xFFFFFFFF, 168);
namespace\__fill($__bloodpdfEngineM, ($l5 + 2952) & 0xFFFFFFFF, 0, 168);
$l1 = (namespace\__loadI32($l5 + 3120));
$t42 = namespace\f74(($l5 + 3816) & 0xFFFFFFFF, 168, 1102528187);
namespace\__copy($__bloodpdfEngineM, $t42, ($l5 + 2784) & 0xFFFFFFFF, 168);
$l13 = (\is_int($v64 = $l13 + -1) ? $v64 : namespace\__add64($l13, -1));
$l10 = ($l10 + 24) & 0xFFFFFFFF;
continue 1;
}
B175:
F318::run(($l5 + 3872) & 0xFFFFFFFF);
$l1 = (namespace\__loadI32($l5 + 3816));
$l13 = (namespace\__loadI64($l5 + 3824));
F335::run(($l5 + 2616) & 0xFFFFFFFF, $l1, $l13);
$t45 = namespace\__loadI64($l5 + 3832);
F336::run($l1, $l13, $t45);
if (((($l3 & 1) === 0))) { goto B201; }
$t47 = namespace\__loadI32($l5 + 2664);
$t48 = namespace\__loadI64($l5 + 2672);
F259::run(($l5 + 2592) & 0xFFFFFFFF, $l2, $t47, $t48);
$l14 = (namespace\__loadI64($l5 + 2600));
$l13 = $l14;
$l15 = (namespace\__loadI32($l5 + 2592));
$l1 = $l15;
while (true) {
if ((++$__bloodpdfEngineTicks & 8191) === 0) namespace\__deadline();
if ((($l13 === 0))) { goto B213; }
namespace\__storeI64($l5 + 2584, (namespace\__loadI64($l1 + 16)));
namespace\__storeI64($l5 + 2576, (namespace\__loadI64($l1 + 8)));
namespace\__storeI64($l5 + 2568, (namespace\__loadI64($l1)));
$l10 = (namespace\f74($l4, 24, 1102528187));
namespace\__storeI64($l10 + 16, (namespace\__loadI64($l5 + 2584)));
namespace\__storeI64($l10 + 8, (namespace\__loadI64($l5 + 2576)));
namespace\__storeI64($l10, (namespace\__loadI64($l5 + 2568)));
$l13 = (\is_int($v64 = $l13 + -1) ? $v64 : namespace\__add64($l13, -1));
$l1 = ($l1 + 24) & 0xFFFFFFFF;
continue 1;
}
B213:
$l13 = (namespace\__loadI64(0 + 1299160));
$l17 = $l13 & 4294967295;
namespace\__storeI64(0 + 1299160, ((($l17 === 4294967295)) ? 4294967295 : ((\is_int($v64 = $l17 + 1) ? $v64 : namespace\__add64($l17, 1)))) | ($l13 & -4294967296));
$l17 = (namespace\__loadI64($l5 + 2608));
namespace\f325($l15, ($l15) ? ((($l17 === 0)) ? $l14 : 0) : $l14, $l17);
namespace\__storeI6432(0 + 1299160, $l13);
B201:
F723::run(($l5 + 24) & 0xFFFFFFFF, ($l5 + 4432) & 0xFFFFFFFF, ($l5 + 2616) & 0xFFFFFFFF, $l6, $l7);
F340::run(($l5 + 2616) & 0xFFFFFFFF);
F319::run($l0);
namespace\__copy($__bloodpdfEngineM, $l0, ($l5 + 24) & 0xFFFFFFFF, 2496);
namespace\__copy($__bloodpdfEngineM, ($l5 + 24) & 0xFFFFFFFF, ($l5 + 4432) & 0xFFFFFFFF, 280);
$l1 = ($l0 + 2496) & 0xFFFFFFFF;
F318::run($l1);
namespace\__copy($__bloodpdfEngineM, $l1, ($l5 + 24) & 0xFFFFFFFF, 280);
$__bloodpdfEngineG0 = ($l5 + 4736) & 0xFFFFFFFF;
return;
B101:
if ((($l14 < 1))) { goto B257; }
namespace\f64($l10);
B257:
$l15 = (F722::run(($l5 + 4432) & 0xFFFFFFFF, $l1, 1245680));
$l16 = (namespace\f74($l11, 8, 1102528187));
namespace\__storeI328($l16 + 4, 1);
namespace\__storeI32($l16, $l15);
goto B98;
B100:
namespace\f64($l10);
B99:
if (((($l15 & 1) === 0))) { goto B98; }
$t65 = F722::run(($l5 + 4432) & 0xFFFFFFFF, $l1, $l12);
B98:
$l13 = (\is_int($v64 = $l13 + -1) ? $v64 : namespace\__add64($l13, -1));
$l1 = ($l1 + 1) & 0xFFFFFFFF;
continue 1;
}
}
}
