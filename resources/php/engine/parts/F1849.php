<?php
namespace JoDeveloper\LaravelPdf\Generated\Engine;
final class F1849 {
public static function run($l0, $l1, $l2, $l3) {
global $__bloodpdfEngineTicks;
global $__bloodpdfEngineM, $__bloodpdfEngineN;
global $__bloodpdfEngineG0;
$l6 = 0;
$l7 = 0;
$l8 = 0;
$l9 = 0;
$l10 = 0;
$l11 = 0;
$l12 = 0;
$l13 = 0;
$l14 = 0;
$l15 = 0;
$l16 = 0;
$l17 = 0;
$l18 = 0;
$l19 = 0;
$l20 = 0;
$l21 = 0;
$l22 = 0;
$l23 = 0;
$l24 = 0;
$l25 = 0;
$l26 = 0;
$l27 = 0;
$l28 = 0;
$l29 = 0;
$l30 = 0;
$l31 = 0;
$l32 = 0;
$l33 = 0;
$l34 = 0.0;
$l35 = 0;
$l36 = 0.0;
$l37 = 0.0;
$l38 = 0.0;
$l39 = 0.0;
$l40 = 0.0;
$l41 = 0.0;
$l42 = 0.0;
$l4 = ($__bloodpdfEngineG0 - 5600) & 0xFFFFFFFF;
$__bloodpdfEngineG0 = $l4;
$l5 = 0;
namespace\__fill($__bloodpdfEngineM, ($l4 + 4328) & 0xFFFFFFFF, 0, 624);
namespace\__fill($__bloodpdfEngineM, ($l4 + 3024) & 0xFFFFFFFF, 0, 616);
if (((((int)(((\abs($l2)) < (1.0E-9)))) === 0))) { goto B46; }
if (((((int)(((\abs($l3)) < (1.0E-9)))) === 0))) { goto B46; }
namespace\__storeI64($l0 + 16, (namespace\__loadI64($l1 + 16)));
namespace\__storeI64($l0 + 8, (namespace\__loadI64($l1 + 8)));
namespace\__storeI64($l0, (namespace\__loadI64($l1)));
goto B45;
B46:
$l6 = 0;
$l7 = (namespace\__loadI64($l1 + 8));
if ((($l7 === 0))) { goto B60; }
namespace\f73(($l4 + 8) & 0xFFFFFFFF, 0, 0, 0, 624, $l7, 0, 788127921);
$l5 = (namespace\__loadI32($l4 + 8));
$l6 = (namespace\__loadI64($l4 + 24));
B60:
namespace\__store24($l4 + 5576, $l6, 0, $l5);
$l8 = ((($l4 + 3024) & 0xFFFFFFFF) + 8) & 0xFFFFFFFF;
$l9 = ($l4 + 3352) & 0xFFFFFFFF;
$l10 = ((($l4 + 2872) & 0xFFFFFFFF) + 56) & 0xFFFFFFFF;
$l11 = ((($l4 + 656) & 0xFFFFFFFF) + 56) & 0xFFFFFFFF;
$l12 = ((($l4 + 4328) & 0xFFFFFFFF) + 72) & 0xFFFFFFFF;
$l13 = ($l4 + 722) & 0xFFFFFFFF;
$l14 = ($l4 + 4498) & 0xFFFFFFFF;
$l15 = (($l4 + 656) & 0xFFFFFFFF) | 1;
$l16 = ($l4 + 4488) & 0xFFFFFFFF;
$l17 = ($l4 + 4433) & 0xFFFFFFFF;
$l18 = ($l4 + 4432) & 0xFFFFFFFF;
$l19 = (($l4 + 3024) & 0xFFFFFFFF) | 1;
$l20 = ((($l4 + 1274) & 0xFFFFFFFF) + 7) & 0xFFFFFFFF;
$l21 = ($l4 + 3345) & 0xFFFFFFFF;
$l22 = ((($l4 + 1433) & 0xFFFFFFFF) + 7) & 0xFFFFFFFF;
$l23 = ($l4 + 3544) & 0xFFFFFFFF;
$l24 = ($l4 + 4368) & 0xFFFFFFFF;
$l25 = ($l4 + 4344) & 0xFFFFFFFF;
$l26 = ((($l4 + 4328) & 0xFFFFFFFF) + 8) & 0xFFFFFFFF;
$l27 = (namespace\__loadI64($l1 + 16));
$l28 = (namespace\__loadI32($l1));
$l29 = 0;
while (true) {
if ((++$__bloodpdfEngineTicks & 8191) === 0) namespace\__deadline();
if ((($l29 === $l7))) { goto B99; }
namespace\__copy($__bloodpdfEngineM, ($l4 + 4952) & 0xFFFFFFFF, ($l28 + (namespace\__mul32((($l29 & 0xFFFFFFFF)), 624))) & 0xFFFFFFFF, 624);
if ((($l27 !== 0))) { goto B105; }
F1882::run(($l4 + 4952) & 0xFFFFFFFF);
B105:
$l29 = (\is_int($v64 = $l29 + 1) ? $v64 : namespace\__add64($l29, 1));
F520::run(($l4 + 4328) & 0xFFFFFFFF);
namespace\__copy($__bloodpdfEngineM, ($l4 + 4328) & 0xFFFFFFFF, ($l4 + 4952) & 0xFFFFFFFF, 624);
namespace\__copy($__bloodpdfEngineM, ($l4 + 32) & 0xFFFFFFFF, ($l4 + 4952) & 0xFFFFFFFF, 624);
F2098::run(($l4 + 32) & 0xFFFFFFFF, ($l4 + 4328) & 0xFFFFFFFF);
$t14 = ((namespace\__loadI328U($l4 + 32)) + 4294967287) & 0xFFFFFFFF;
if ($t14 === 0) { goto B130; } elseif ($t14 === 1) { goto B115; } elseif ($t14 === 2) { goto B129; } elseif ($t14 === 3) { goto B128; } elseif ($t14 === 4) { goto B127; } elseif ($t14 === 5) { goto B132; } elseif ($t14 === 6) { goto B126; } elseif ($t14 === 7) { goto B125; } elseif ($t14 === 8) { goto B124; } elseif ($t14 === 9) { goto B123; } elseif ($t14 === 10) { goto B122; } elseif ($t14 === 11) { goto B121; } elseif ($t14 === 12) { goto B120; } elseif ($t14 === 13) { goto B119; } elseif ($t14 === 14) { goto B118; } elseif ($t14 === 15) { goto B131; } elseif ($t14 === 16) { goto B117; } elseif ($t14 === 17) { goto B116; } else { goto B115; }
B132:
$l30 = (namespace\__loadI64($l26));
namespace\__storeI64($l26, 0);
$l6 = (namespace\__loadI64($l26 + 8));
namespace\__storeI64($l26 + 8, 0);
$l31 = (namespace\__loadI64($l26 + 16));
namespace\__storeI64($l26 + 16, 0);
namespace\__storeI64($l4 + 4144, $l30);
namespace\__storeI64($l4 + 4160, $l31);
namespace\__storeI64($l4 + 4152, $l6);
$l5 = ($l30 & 0xFFFFFFFF);
$l1 = 216;
$l32 = (namespace\__loadI328U($l4 + 4360));
$l33 = (namespace\__loadI32($l4 + 4148));
$l30 = $l6;
while (true) {
if ((++$__bloodpdfEngineTicks & 8191) === 0) namespace\__deadline();
if ((($l6 === 0))) { goto B156; }
$t21 = namespace\__loadF64((($l5 + $l1) & 0xFFFFFFFF));
$l34 = $l2 + $t21;
if ((($l31 !== 0))) { goto B163; }
namespace\__storeI64($l4 + 672, 0);
namespace\__storeI64($l4 + 664, $l30);
$l33 = 0;
namespace\__storeI32($l4 + 660, 0);
namespace\__storeI32($l4 + 656, $l5);
F2099::run(($l4 + 656) & 0xFFFFFFFF, $l30, $l30);
$l31 = (namespace\__loadI64($l4 + 672));
$l30 = (namespace\__loadI64($l4 + 664));
$l5 = (namespace\__loadI32($l4 + 656));
B163:
$l35 = ($l5 + $l1) & 0xFFFFFFFF;
namespace\__storeF64($l35, $l34);
$l35 = ($l35 + 8) & 0xFFFFFFFF;
$t26 = namespace\__loadF64($l35);
namespace\__storeF64($l35, $l3 + $t26);
$l6 = (\is_int($v64 = $l6 + -1) ? $v64 : namespace\__add64($l6, -1));
$l1 = ($l1 + 312) & 0xFFFFFFFF;
continue 1;
}
B156:
namespace\__storeI64($l4 + 4160, $l31);
namespace\__storeI32($l4 + 4144, $l5);
namespace\__storeI64($l4 + 4152, $l30);
namespace\__storeI32($l4 + 4148, $l33);
F71::run(($l4 + 5576) & 0xFFFFFFFF, ($l4 + 4144) & 0xFFFFFFFF, $l32);
continue 1;
B131:
namespace\__copy($__bloodpdfEngineM, ($l4 + 3024) & 0xFFFFFFFF, $l26, 616);
namespace\__fill($__bloodpdfEngineM, $l26, 0, 616);
namespace\__storeI64($l4 + 1528, (namespace\__loadI64($l23 + 16)));
namespace\__storeI64($l4 + 1520, (namespace\__loadI64($l23 + 8)));
namespace\__storeI64($l4 + 1512, (namespace\__loadI64($l23)));
F2100::run($l23, ($l4 + 1512) & 0xFFFFFFFF, $l2, $l3);
$l1 = (namespace\__loadI328U($l4 + 3344));
namespace\__storeI328($l4 + 3344, 0);
if ((($l1 === 0))) { goto B208; }
namespace\__copy($__bloodpdfEngineM, ($l4 + 656) & 0xFFFFFFFF, $l9, 72);
F1630::run(($l4 + 656) & 0xFFFFFFFF);
F2101::run($l9);
if ((((namespace\__loadI328U($l4 + 721)) !== 1))) { goto B214; }
$t34 = namespace\__loadF64($l4 + 688);
namespace\__storeF64($l4 + 688, $l2 + $t34);
$t35 = namespace\__loadF64($l4 + 696);
namespace\__storeF64($l4 + 696, $l3 + $t35);
$t36 = namespace\__loadF64($l4 + 704);
namespace\__storeF64($l4 + 704, $l2 + $t36);
$t37 = namespace\__loadF64($l4 + 712);
namespace\__storeF64($l4 + 712, $l3 + $t37);
B214:
namespace\__copy($__bloodpdfEngineM, $l22, ($l4 + 656) & 0xFFFFFFFF, 72);
namespace\__storeI328($l4 + 3344, 1);
namespace\__copy($__bloodpdfEngineM, $l21, ($l4 + 1433) & 0xFFFFFFFF, 79);
B208:
$l1 = (namespace\__loadI328U($l4 + 3024));
namespace\__storeI328($l4 + 3024, 0);
if ((($l1 === 0))) { goto B234; }
namespace\__copy($__bloodpdfEngineM, ($l4 + 2872) & 0xFFFFFFFF, $l8, 152);
namespace\__copy($__bloodpdfEngineM, ($l4 + 656) & 0xFFFFFFFF, $l8, 152);
F1630::run($l11);
F2101::run($l10);
if ((((namespace\__loadI328U($l4 + 656)) !== 1))) { goto B241; }
$t42 = namespace\__loadF64($l4 + 704);
namespace\__storeF64($l4 + 704, $l3 + $t42);
$t43 = namespace\__loadF64($l4 + 696);
namespace\__storeF64($l4 + 696, $l2 + $t43);
B241:
namespace\__copy($__bloodpdfEngineM, $l20, ($l4 + 656) & 0xFFFFFFFF, 152);
namespace\__storeI328($l4 + 3024, 1);
namespace\__copy($__bloodpdfEngineM, $l19, ($l4 + 1274) & 0xFFFFFFFF, 159);
B234:
namespace\__copy($__bloodpdfEngineM, ($l4 + 656) & 0xFFFFFFFF, ($l4 + 3024) & 0xFFFFFFFF, 616);
namespace\__fill($__bloodpdfEngineM, ($l4 + 3024) & 0xFFFFFFFF, 0, 616);
F1487::run(($l4 + 5576) & 0xFFFFFFFF, ($l4 + 656) & 0xFFFFFFFF);
continue 1;
B130:
$l6 = (namespace\__loadI64($l25));
namespace\__storeI64($l25, 0);
$l31 = (namespace\__loadI64($l25 + 8));
namespace\__storeI64($l25 + 8, 0);
$l30 = (namespace\__loadI64($l25 + 16));
namespace\__storeI64($l25 + 16, 0);
namespace\__storeI64($l4 + 4304, $l6);
namespace\__storeI64($l4 + 4312, $l31);
namespace\__storeI64($l4 + 4320, $l30);
$l1 = (namespace\__loadI328U($l4 + 4336));
F1849::run(($l4 + 1560) & 0xFFFFFFFF, ($l4 + 4304) & 0xFFFFFFFF, $l2, $l3);
F1770::run(($l4 + 5576) & 0xFFFFFFFF, $l1, ($l4 + 1560) & 0xFFFFFFFF);
continue 1;
B129:
$l34 = (namespace\__loadF64($l4 + 4360));
namespace\__storeF64($l4 + 4280, $l34);
$l36 = (namespace\__loadF64($l4 + 4352));
namespace\__storeF64($l4 + 4272, $l36);
$l37 = (namespace\__loadF64($l4 + 4344));
namespace\__storeF64($l4 + 4264, $l37);
$l38 = (namespace\__loadF64($l4 + 4336));
namespace\__storeF64($l4 + 4256, $l38);
$t52 = namespace\__loadF64($l4 + 4376);
namespace\__storeF64($l4 + 4296, ($l3 + $t52) - (($l2 * $l37) + ($l3 * $l34)));
$t53 = namespace\__loadF64($l4 + 4368);
namespace\__storeF64($l4 + 4288, ($l2 + $t53) - (($l2 * $l38) + ($l3 * $l36)));
F1640::run(($l4 + 5576) & 0xFFFFFFFF, ($l4 + 4256) & 0xFFFFFFFF);
continue 1;
B128:
$l34 = (namespace\__loadF64($l4 + 4336));
$l36 = (namespace\__loadF64($l4 + 4344));
$l37 = (namespace\__loadF64($l4 + 4352));
$l38 = (namespace\__loadF64($l4 + 4360));
namespace\__copy($__bloodpdfEngineM, ($l4 + 4192) & 0xFFFFFFFF, $l24, 64);
namespace\__storeF64($l4 + 1928, $l38);
namespace\__storeF64($l4 + 1920, $l37);
namespace\__storeF64($l4 + 1912, $l3 + $l36);
namespace\__storeF64($l4 + 1904, $l2 + $l34);
F2102::run(($l4 + 5576) & 0xFFFFFFFF, ($l4 + 1904) & 0xFFFFFFFF, ($l4 + 4192) & 0xFFFFFFFF);
continue 1;
B127:
$l6 = (namespace\__loadI64($l26));
namespace\__storeI64($l26, 0);
$l31 = (namespace\__loadI64($l26 + 8));
namespace\__storeI64($l26 + 8, 0);
$l30 = (namespace\__loadI64($l26 + 16));
namespace\__storeI64($l26 + 16, 0);
namespace\__storeI64($l4 + 4184, $l30);
namespace\__storeI64($l4 + 4176, $l31);
namespace\__storeI64($l4 + 4168, $l6);
$l1 = (namespace\__loadI328U($l4 + 4360));
F2100::run(($l4 + 1536) & 0xFFFFFFFF, ($l4 + 4168) & 0xFFFFFFFF, $l2, $l3);
F1995::run(($l4 + 5576) & 0xFFFFFFFF, ($l4 + 1536) & 0xFFFFFFFF, $l1);
continue 1;
B126:
$l34 = (namespace\__loadF64($l4 + 4336));
$l36 = (namespace\__loadF64($l4 + 4344));
$l37 = (namespace\__loadF64($l4 + 4352));
$l38 = (namespace\__loadF64($l4 + 4360));
namespace\__copy($__bloodpdfEngineM, ($l4 + 4080) & 0xFFFFFFFF, $l24, 64);
namespace\__storeF64($l4 + 1896, $l38);
namespace\__storeF64($l4 + 1888, $l37);
namespace\__storeF64($l4 + 1880, $l3 + $l36);
namespace\__storeF64($l4 + 1872, $l2 + $l34);
$t66 = namespace\__loadI32($l4 + 4432);
F1629::run(($l4 + 5576) & 0xFFFFFFFF, ($l4 + 1872) & 0xFFFFFFFF, ($l4 + 4080) & 0xFFFFFFFF, $t66);
continue 1;
B125:
$l34 = (namespace\__loadF64($l4 + 4336));
$l36 = (namespace\__loadF64($l4 + 4344));
$l37 = (namespace\__loadF64($l4 + 4352));
$l38 = (namespace\__loadF64($l4 + 4360));
namespace\__copy($__bloodpdfEngineM, ($l4 + 4016) & 0xFFFFFFFF, $l24, 64);
namespace\__storeF64($l4 + 1864, $l38);
namespace\__storeF64($l4 + 1856, $l37);
namespace\__storeF64($l4 + 1848, $l3 + $l36);
namespace\__storeF64($l4 + 1840, $l2 + $l34);
$t71 = namespace\__loadI32($l4 + 4432);
$t72 = namespace\__loadF64($l4 + 4440);
F1866::run(($l4 + 5576) & 0xFFFFFFFF, ($l4 + 1840) & 0xFFFFFFFF, ($l4 + 4016) & 0xFFFFFFFF, $t71, $t72);
continue 1;
B124:
$l34 = (namespace\__loadF64($l4 + 4368));
$l36 = (namespace\__loadF64($l4 + 4376));
$l37 = (namespace\__loadF64($l4 + 4384));
$l38 = (namespace\__loadF64($l4 + 4392));
$l39 = (namespace\__loadF64($l4 + 4336));
$l40 = (namespace\__loadF64($l4 + 4344));
$l41 = (namespace\__loadF64($l4 + 4352));
$l42 = (namespace\__loadF64($l4 + 4360));
namespace\__copy($__bloodpdfEngineM, ($l4 + 3952) & 0xFFFFFFFF, $l12, 64);
namespace\__storeF64($l4 + 1832, $l42);
namespace\__storeF64($l4 + 1824, $l41);
namespace\__storeF64($l4 + 1816, $l3 + $l40);
namespace\__storeF64($l4 + 1808, $l2 + $l39);
namespace\__storeF64($l4 + 1800, $l38);
namespace\__storeF64($l4 + 1792, $l37);
namespace\__storeF64($l4 + 1784, $l3 + $l36);
namespace\__storeF64($l4 + 1776, $l2 + $l34);
namespace\__storeF64($l4 + 1768, (namespace\__loadF64($l4 + 4488)));
namespace\__storeF64($l4 + 1760, (namespace\__loadF64($l4 + 4480)));
$t83 = namespace\__loadF64($l4 + 4472);
namespace\__storeF64($l4 + 1752, $l3 + $t83);
$t84 = namespace\__loadF64($l4 + 4464);
namespace\__storeF64($l4 + 1744, $l2 + $t84);
$t85 = namespace\__loadI32($l4 + 4496);
$t86 = namespace\__loadF64($l4 + 4504);
F1877::run(($l4 + 5576) & 0xFFFFFFFF, ($l4 + 1808) & 0xFFFFFFFF, ($l4 + 1776) & 0xFFFFFFFF, ($l4 + 3952) & 0xFFFFFFFF, ($l4 + 1744) & 0xFFFFFFFF, $t85, $t86);
continue 1;
B123:
$l34 = (namespace\__loadF64($l4 + 4336));
$l36 = (namespace\__loadF64($l4 + 4344));
$l37 = (namespace\__loadF64($l4 + 4352));
$l38 = (namespace\__loadF64($l4 + 4360));
namespace\__copy($__bloodpdfEngineM, ($l4 + 3888) & 0xFFFFFFFF, $l24, 64);
namespace\__storeF64($l4 + 1736, $l38);
namespace\__storeF64($l4 + 1728, $l37);
namespace\__storeF64($l4 + 1720, $l3 + $l36);
namespace\__storeF64($l4 + 1712, $l2 + $l34);
$t91 = namespace\__loadI32($l4 + 4432);
$t92 = namespace\__loadF64($l4 + 4440);
$t93 = namespace\__loadI328U($l4 + 4448);
F1847::run(($l4 + 5576) & 0xFFFFFFFF, ($l4 + 1712) & 0xFFFFFFFF, ($l4 + 3888) & 0xFFFFFFFF, $t91, $t92, $t93);
continue 1;
B122:
$l39 = (namespace\__loadF64($l4 + 4336));
$l40 = (namespace\__loadF64($l4 + 4344));
$l41 = (namespace\__loadF64($l4 + 4352));
$l42 = (namespace\__loadF64($l4 + 4360));
namespace\__copy($__bloodpdfEngineM, ($l4 + 3824) & 0xFFFFFFFF, $l24, 64);
namespace\__storeI32($l13, (namespace\__loadI32($l14)));
namespace\__storeI3216($l13 + 4, (namespace\__loadI3216U($l14 + 4)));
namespace\__storeI64($l4 + 680, (namespace\__loadI64($l18 + 24)));
namespace\__storeI64($l4 + 672, (namespace\__loadI64($l18 + 16)));
namespace\__storeI64($l4 + 664, (namespace\__loadI64($l18 + 8)));
namespace\__storeI64($l4 + 656, (namespace\__loadI64($l18)));
$l35 = (namespace\__loadI328U($l4 + 4496));
$l34 = (namespace\__loadF64($l4 + 4464));
$l36 = (namespace\__loadF64($l4 + 4472));
$l37 = (namespace\__loadF64($l4 + 4480));
$l38 = (namespace\__loadF64($l4 + 4488));
$l5 = (namespace\__loadI328U($l4 + 4497));
namespace\__fill($__bloodpdfEngineM, $l18, 0, 72);
$l1 = $l5 & 1;
namespace\__storeF64($l4 + 712, ($l1) ? ($l3 + $l38) : $l38);
namespace\__storeF64($l4 + 704, ($l1) ? ($l2 + $l37) : $l37);
namespace\__storeF64($l4 + 696, ($l1) ? ($l3 + $l36) : $l36);
namespace\__storeF64($l4 + 688, ($l1) ? ($l2 + $l34) : $l34);
namespace\__storeI328($l4 + 721, $l5);
namespace\__storeI328($l4 + 720, $l35);
namespace\__storeF64($l4 + 1704, $l42);
namespace\__storeF64($l4 + 1696, $l41);
namespace\__storeF64($l4 + 1688, $l3 + $l40);
namespace\__storeF64($l4 + 1680, $l2 + $l39);
F1631::run(($l4 + 5576) & 0xFFFFFFFF, ($l4 + 1680) & 0xFFFFFFFF, ($l4 + 3824) & 0xFFFFFFFF, ($l4 + 656) & 0xFFFFFFFF);
continue 1;
B121:
$l37 = (namespace\__loadF64($l4 + 4336));
$l38 = (namespace\__loadF64($l4 + 4344));
$l39 = (namespace\__loadF64($l4 + 4352));
$l40 = (namespace\__loadF64($l4 + 4360));
namespace\__copy($__bloodpdfEngineM, ($l4 + 3760) & 0xFFFFFFFF, $l24, 64);
$l1 = (namespace\__loadI328U($l4 + 4432));
namespace\__copy($__bloodpdfEngineM, $l15, $l17, 39);
$l34 = (namespace\__loadF64($l4 + 4472));
$l36 = (namespace\__loadF64($l4 + 4480));
namespace\__copy($__bloodpdfEngineM, $l11, $l16, 96);
namespace\__fill($__bloodpdfEngineM, $l18, 0, 152);
$l5 = (int)(($l1 === 1));
namespace\__storeF64($l4 + 704, ($l5) ? ($l3 + $l36) : $l36);
namespace\__storeF64($l4 + 696, ($l5) ? ($l2 + $l34) : $l34);
namespace\__storeI328($l4 + 656, $l1);
namespace\__storeF64($l4 + 1672, $l40);
namespace\__storeF64($l4 + 1664, $l39);
namespace\__storeF64($l4 + 1656, $l3 + $l38);
namespace\__storeF64($l4 + 1648, $l2 + $l37);
F1632::run(($l4 + 5576) & 0xFFFFFFFF, ($l4 + 1648) & 0xFFFFFFFF, ($l4 + 3760) & 0xFFFFFFFF, ($l4 + 656) & 0xFFFFFFFF);
continue 1;
B120:
$l34 = (namespace\__loadF64($l4 + 4336));
$l36 = (namespace\__loadF64($l4 + 4344));
$l37 = (namespace\__loadF64($l4 + 4352));
$l38 = (namespace\__loadF64($l4 + 4360));
namespace\__copy($__bloodpdfEngineM, ($l4 + 3696) & 0xFFFFFFFF, $l24, 64);
namespace\__copy($__bloodpdfEngineM, ($l4 + 3640) & 0xFFFFFFFF, $l18, 56);
namespace\__fill($__bloodpdfEngineM, $l18, 0, 56);
namespace\__storeF64($l4 + 1640, $l38);
namespace\__storeF64($l4 + 1632, $l37);
namespace\__storeF64($l4 + 1624, $l3 + $l36);
namespace\__storeF64($l4 + 1616, $l2 + $l34);
F1944::run(($l4 + 5576) & 0xFFFFFFFF, ($l4 + 1616) & 0xFFFFFFFF, ($l4 + 3696) & 0xFFFFFFFF, ($l4 + 3640) & 0xFFFFFFFF);
continue 1;
B119:
$t121 = namespace\__loadF64($l4 + 4336);
$t122 = namespace\__loadF64($l4 + 4344);
$t123 = namespace\__loadF64($l4 + 4352);
$t124 = namespace\__loadF64($l4 + 4360);
$t125 = namespace\__loadI32($l4 + 4368);
$t126 = namespace\__loadF64($l4 + 4376);
$t127 = namespace\__loadI328U($l4 + 4384);
F2000::run(($l4 + 5576) & 0xFFFFFFFF, $l2 + $t121, $l3 + $t122, $l2 + $t123, $l3 + $t124, $t125, $t126, $t127);
continue 1;
B118:
$t128 = namespace\__loadF64($l4 + 4336);
$t129 = namespace\__loadF64($l4 + 4344);
$t130 = namespace\__loadF64($l4 + 4352);
$t131 = namespace\__loadF64($l4 + 4360);
$t132 = namespace\__loadI32($l4 + 4368);
$t133 = namespace\__loadF64($l4 + 4376);
$t134 = namespace\__loadI328U($l4 + 4384);
F2103::run(($l4 + 5576) & 0xFFFFFFFF, $l2 + $t128, $l3 + $t129, $l2 + $t130, $l3 + $t131, $t132, $t133, $t134);
continue 1;
B117:
namespace\__copy($__bloodpdfEngineM, ($l4 + 2560) & 0xFFFFFFFF, $l26, 312);
namespace\__fill($__bloodpdfEngineM, $l26, 0, 312);
$t135 = namespace\__loadF64($l4 + 2776);
namespace\__storeF64($l4 + 2776, $l2 + $t135);
$t136 = namespace\__loadF64($l4 + 2784);
namespace\__storeF64($l4 + 2784, $l3 + $t136);
F1481::run(($l4 + 5576) & 0xFFFFFFFF, ($l4 + 2560) & 0xFFFFFFFF);
continue 1;
B116:
namespace\__storeF64($l4 + 1608, (namespace\__loadF64($l4 + 4368)));
namespace\__storeF64($l4 + 1600, (namespace\__loadF64($l4 + 4360)));
$t139 = namespace\__loadF64($l4 + 4352);
namespace\__storeF64($l4 + 1592, $l3 + $t139);
$t140 = namespace\__loadF64($l4 + 4344);
namespace\__storeF64($l4 + 1584, $l2 + $t140);
$t141 = namespace\__loadI32($l4 + 4336);
F1881::run(($l4 + 5576) & 0xFFFFFFFF, $t141, ($l4 + 1584) & 0xFFFFFFFF);
continue 1;
B115:
namespace\__copy($__bloodpdfEngineM, ($l4 + 1936) & 0xFFFFFFFF, ($l4 + 4328) & 0xFFFFFFFF, 624);
namespace\__fill($__bloodpdfEngineM, ($l4 + 4328) & 0xFFFFFFFF, 0, 624);
F60::run(($l4 + 5576) & 0xFFFFFFFF, ($l4 + 1936) & 0xFFFFFFFF);
continue 1;
}
B99:
$l6 = (namespace\__loadI64(0 + 1299352));
$l29 = $l6 & 4294967295;
namespace\__storeI64(0 + 1299352, ((($l29 === 4294967295)) ? 4294967295 : ((\is_int($v64 = $l29 + 1) ? $v64 : namespace\__add64($l29, 1)))) | ($l6 & -4294967296));
F300::run($l28, ($l28) ? ((($l27 === 0)) ? $l7 : 0) : $l7, $l27);
namespace\__storeI6432(0 + 1299352, $l6);
namespace\__storeI64($l0, (namespace\__loadI64($l4 + 5576)));
namespace\__storeI64($l0 + 8, (namespace\__loadI64($l4 + 5584)));
namespace\__storeI64($l0 + 16, (namespace\__loadI64($l4 + 5592)));
F520::run(($l4 + 4328) & 0xFFFFFFFF);
B45:
$__bloodpdfEngineG0 = ($l4 + 5600) & 0xFFFFFFFF;
}
}
