<?php
namespace JoDeveloper\LaravelPdf\Generated\Engine;
final class F302 {
public static function run($l0, $l1, $l2, $l3) {
global $__bloodpdfEngineTicks;
global $__bloodpdfEngineM, $__bloodpdfEngineN;
global $__bloodpdfEngineG0;
$l5 = 0;
$l6 = 0;
$l7 = 0.0;
$l8 = 0.0;
$l9 = 0;
$l10 = 0;
$l11 = 0;
$l12 = 0;
$l13 = 0.0;
$l14 = 0.0;
$l15 = 0.0;
$l16 = 0;
$l4 = ($__bloodpdfEngineG0 - 5056) & 0xFFFFFFFF;
$__bloodpdfEngineG0 = $l4;
namespace\__fill($__bloodpdfEngineM, ($l4 + 1552) & 0xFFFFFFFF, 0, 168);
namespace\__copy($__bloodpdfEngineM, ($l4 + 32) & 0xFFFFFFFF, $l3, 696);
namespace\__storeI328($l3, 0);
if ((((namespace\__loadI328U($l4 + 32)) !== 1))) { goto B20; }
F303::run(($l4 + 32) & 0xFFFFFFFF);
B20:
$l3 = (namespace\__loadI32($l1));
$l5 = (namespace\__loadI64($l1 + 8));
namespace\__storeI64($l4 + 4080, 0);
namespace\__fill($__bloodpdfEngineM, ($l4 + 2064) & 0xFFFFFFFF, 0, 176);
namespace\__fill($__bloodpdfEngineM, ($l4 + 1720) & 0xFFFFFFFF, 0, 176);
namespace\__storeI64($l4 + 4088, 0);
namespace\__storeI64($l4 + 4096, 0);
namespace\__storeI64($l4 + 4104, 0);
$l6 = (namespace\__loadI328U($l2 + 298));
$l7 = (namespace\__loadF64((($l2 + (($l6) ? 240 : 248)) & 0xFFFFFFFF)));
$l8 = (namespace\__loadF64((($l2 + (($l6) ? 248 : 240)) & 0xFFFFFFFF)));
$l9 = 1000;
$l10 = $l5;
$l6 = (($l5 === 0)) ? 1299584 : $l3;
$l3 = $l6;
while (true) {
if ((++$__bloodpdfEngineTicks & 8191) === 0) namespace\__deadline();
if ((($l10 === 0))) { goto B46; }
F304::run(($l4 + 3912) & 0xFFFFFFFF, $l3, $l9, $l8, $l7);
namespace\__copy($__bloodpdfEngineM, ($l4 + 3744) & 0xFFFFFFFF, ($l4 + 3912) & 0xFFFFFFFF, 168);
namespace\__fill($__bloodpdfEngineM, ($l4 + 3912) & 0xFFFFFFFF, 0, 168);
$l9 = (namespace\__loadI32($l4 + 4080));
$t9 = namespace\f69(($l4 + 4088) & 0xFFFFFFFF, 168, 2286205619);
namespace\__copy($__bloodpdfEngineM, $t9, ($l4 + 3744) & 0xFFFFFFFF, 168);
$l10 = (\is_int($v64 = $l10 + -1) ? $v64 : namespace\__add64($l10, -1));
$l3 = ($l3 + 24) & 0xFFFFFFFF;
continue 1;
}
B46:
$l11 = ($l2 + 72) & 0xFFFFFFFF;
$l10 = (namespace\__loadI64((($l2 + 88) & 0xFFFFFFFF)));
$t11 = namespace\__loadI64((($l2 + 80) & 0xFFFFFFFF));
$l12 = (int)((((($l10 < -6917529027641081856)) ? (((($l10 >> 56) & 255)) & 31) : $t11) === 0));
if (($l12)) { goto B64; }
F304::run(($l4 + 3568) & 0xFFFFFFFF, $l11, $l9, $l8, $l7);
$t13 = namespace\f69(($l4 + 4088) & 0xFFFFFFFF, 168, 2286205619);
namespace\__copy($__bloodpdfEngineM, $t13, ($l4 + 3568) & 0xFFFFFFFF, 168);
B64:
$l3 = (namespace\__loadI32($l4 + 4088));
$l10 = (namespace\__loadI64($l4 + 4096));
F305::run(($l4 + 3400) & 0xFFFFFFFF, $l3, $l10);
$t16 = namespace\__loadI64($l4 + 4104);
F306::run($l3, $l10, $t16);
$l13 = (F307::run((namespace\__loadF64($l2 + 288))));
F308::run(($l4 + 2832) & 0xFFFFFFFF, ($l4 + 3400) & 0xFFFFFFFF, $l2);
F242::run(($l4 + 2264) & 0xFFFFFFFF, ($l4 + 3400) & 0xFFFFFFFF, $l2, 0, 1245920, 0, 0);
$l14 = (\floor((namespace\__fdiv((namespace\__fdiv((namespace\__loadF64($l4 + 2736)), $l13)), (0.75))))) * (0.75);
$l15 = (namespace\__loadF64($l4 + 2728));
F309::run(($l4 + 2264) & 0xFFFFFFFF);
$l15 = (\floor((namespace\__fdiv((namespace\__fdiv($l15, $l13)), (0.75))))) * (0.75);
if ((((\abs(($l15 - $l8))) > (0.5)))) { goto B93; }
if ((((\abs(($l14 - $l7))) > (0.5)))) { goto B93; }
F309::run(($l4 + 2832) & 0xFFFFFFFF);
goto B92;
B93:
namespace\__zero24($l4 + 2240);
$l3 = 1000;
while (true) {
if ((++$__bloodpdfEngineTicks & 8191) === 0) namespace\__deadline();
if ((($l5 === 0))) { goto B106; }
F304::run(($l4 + 2064) & 0xFFFFFFFF, $l6, $l3, $l15, $l14);
namespace\__copy($__bloodpdfEngineM, ($l4 + 1896) & 0xFFFFFFFF, ($l4 + 2064) & 0xFFFFFFFF, 168);
namespace\__fill($__bloodpdfEngineM, ($l4 + 2064) & 0xFFFFFFFF, 0, 168);
$l3 = (namespace\__loadI32($l4 + 2232));
$t25 = namespace\f69(($l4 + 2240) & 0xFFFFFFFF, 168, 2286205619);
namespace\__copy($__bloodpdfEngineM, $t25, ($l4 + 1896) & 0xFFFFFFFF, 168);
$l5 = (\is_int($v64 = $l5 + -1) ? $v64 : namespace\__add64($l5, -1));
$l6 = ($l6 + 24) & 0xFFFFFFFF;
continue 1;
}
B106:
if (($l12)) { goto B123; }
F304::run(($l4 + 1720) & 0xFFFFFFFF, $l11, $l3, $l15, $l14);
$t27 = namespace\f69(($l4 + 2240) & 0xFFFFFFFF, 168, 2286205619);
namespace\__copy($__bloodpdfEngineM, $t27, ($l4 + 1720) & 0xFFFFFFFF, 168);
B123:
$l3 = (namespace\__loadI32($l4 + 2240));
$l10 = (namespace\__loadI64($l4 + 2248));
F305::run(($l4 + 4112) & 0xFFFFFFFF, $l3, $l10);
$t30 = namespace\__loadI64($l4 + 2256);
F306::run($l3, $l10, $t30);
F310::run(($l4 + 3400) & 0xFFFFFFFF);
namespace\__copy($__bloodpdfEngineM, ($l4 + 3400) & 0xFFFFFFFF, ($l4 + 4112) & 0xFFFFFFFF, 168);
if ((($l13 == (1.0)))) { goto B139; }
$l8 = (namespace\__loadF64($l4 + 3304));
$l7 = (namespace\__loadF64($l4 + 3296));
F309::run(($l4 + 2832) & 0xFFFFFFFF);
$l10 = (namespace\__loadI64($l4 + 3432));
if ((($l10 === 0))) { goto B92; }
$t36 = namespace\__loadI32($l4 + 3400);
$l5 = (namespace\__loadI64($l4 + 3408));
$l3 = (($l5 === 0)) ? 1299584 : $t36;
$l14 = (F311::run($l3, $l5, $l7, $l8));
F312::run(($l4 + 5032) & 0xFFFFFFFF, $l3, $l5);
$l9 = (namespace\__loadI32($l4 + 5032));
$l16 = (namespace\__loadI64($l4 + 5040));
$l6 = (($l16 === 0)) ? 1299584 : $l9;
$l3 = (namespace\__loadI32($l4 + 3424));
while (true) {
if ((++$__bloodpdfEngineTicks & 8191) === 0) namespace\__deadline();
if ((($l10 === 0))) { goto B165; }
$l5 = (namespace\__loadI64((($l3 + 752) & 0xFFFFFFFF)));
$t44 = namespace\__loadI64((($l3 + 744) & 0xFFFFFFFF));
if (((((($l5 < -6917529027641081856)) ? (((($l5 >> 56) & 255)) & 31) : $t44) === 0))) { goto B170; }
F313::run(($l4 + 4112) & 0xFFFFFFFF, ($l3 + 712) & 0xFFFFFFFF, ($l3 + 736) & 0xFFFFFFFF, $l6, $l16, $l14, $l7, $l8);
F314::run($l3);
namespace\__copy($__bloodpdfEngineM, $l3, ($l4 + 4112) & 0xFFFFFFFF, 920);
B170:
$l10 = (\is_int($v64 = $l10 + -1) ? $v64 : namespace\__add64($l10, -1));
$l3 = ($l3 + 920) & 0xFFFFFFFF;
continue 1;
}
B165:
$t46 = namespace\__loadI64($l4 + 5048);
namespace\f315($l9, $l16, $t46);
goto B92;
B139:
F309::run(($l4 + 2832) & 0xFFFFFFFF);
B92:
F241::run(($l4 + 16) & 0xFFFFFFFF, ($l4 + 3400) & 0xFFFFFFFF, $l2, 0, 1245920);
$l8 = (namespace\__loadF64($l4 + 24));
$l7 = (namespace\__loadF64($l4 + 16));
F316::run($l4, ($l4 + 3400) & 0xFFFFFFFF, $l2, 0, 1245920);
$l14 = (namespace\__loadF64($l4 + 8));
$l15 = (namespace\__loadF64($l4));
namespace\__copy($__bloodpdfEngineM, ($l4 + 1552) & 0xFFFFFFFF, ($l4 + 3400) & 0xFFFFFFFF, 168);
namespace\__copy($__bloodpdfEngineM, ($l4 + 1384) & 0xFFFFFFFF, ($l4 + 1552) & 0xFFFFFFFF, 168);
F317::run(($l4 + 920) & 0xFFFFFFFF, ($l4 + 1384) & 0xFFFFFFFF);
if (((namespace\__loadI328U($l4 + 1382)))) { goto B204; }
$t53 = namespace\__loadI32($l4 + 1384);
$t54 = namespace\__loadI64($l4 + 1392);
$t55 = namespace\__loadI64($l4 + 1400);
F318::run($t53, $t54, $t55);
namespace\__zero24($l4 + 1384);
B204:
namespace\__copy($__bloodpdfEngineM, ($l4 + 728) & 0xFFFFFFFF, ($l4 + 1384) & 0xFFFFFFFF, 168);
namespace\__storeI64($l4 + 912, (namespace\__loadI64($l1 + 16)));
namespace\__storeI64($l4 + 904, (namespace\__loadI64($l1 + 8)));
namespace\__storeI64($l4 + 896, (namespace\__loadI64($l1)));
namespace\__copy($__bloodpdfEngineM, ($l0 + 464) & 0xFFFFFFFF, ($l4 + 728) & 0xFFFFFFFF, 192);
namespace\__storeF64($l0 + 680, $l14);
namespace\__storeF64($l0 + 672, $l15);
namespace\__storeF64($l0 + 656, (\floor((namespace\__fdiv((namespace\__fdiv($l7, $l13)), (0.75))))) * (0.75));
namespace\__storeF64($l0 + 664, (\floor((namespace\__fdiv((namespace\__fdiv($l8, $l13)), (0.75))))) * (0.75));
namespace\__copy($__bloodpdfEngineM, $l0, ($l4 + 920) & 0xFFFFFFFF, 464);
$__bloodpdfEngineG0 = ($l4 + 5056) & 0xFFFFFFFF;
}
}
