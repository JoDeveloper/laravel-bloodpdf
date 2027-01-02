<?php
namespace JoDeveloper\LaravelPdf\Generated\Engine;
final class F1391 {
public static function run($l0, $l1, $l2, $l3, $l4, $l5, $l6, $l7, $l8) {
global $__bloodpdfEngineTicks;
global $__bloodpdfEngineM, $__bloodpdfEngineN;
global $__bloodpdfEngineG0;
$l10 = 0;
$l11 = 0.0;
$l12 = 0.0;
$l13 = 0;
$l14 = 0;
$l15 = 0;
$l16 = 0;
$l17 = 0.0;
$l18 = 0.0;
$l19 = 0;
$l9 = ($__bloodpdfEngineG0 - 3984) & 0xFFFFFFFF;
$__bloodpdfEngineG0 = $l9;
namespace\__fill($__bloodpdfEngineM, ($l9 + 552) & 0xFFFFFFFF, 0, 400);
namespace\__zero24($l9 + 32);
namespace\__storeI64($l9 + 24, 0);
namespace\__storeI64($l9 + 3560, 0);
namespace\__storeI64($l9 + 3568, 0);
namespace\__storeI64($l9 + 3576, 0);
$l10 = (namespace\__loadI64($l1 + 152));
if ((!(($l2 ^ \PHP_INT_MIN) < ($l10 ^ \PHP_INT_MIN)))) { goto B25; }
$l11 = (namespace\__loadF64($l3 + 16));
if ((($l11 <= (0.0)))) { goto B25; }
$l12 = (namespace\__loadF64($l3 + 24));
if ((($l12 <= (0.0)))) { goto B25; }
if (($l8 & 1)) { goto B24; }
if (((F1919::run($l1, $l2)) & 1)) { goto B24; }
B25:
F2249::run($l7);
namespace\__fill($__bloodpdfEngineM, $l0, 0, 48);
goto B23;
B24:
F1917::run(($l9 + 24) & 0xFFFFFFFF, $l1, $l2, 1229784);
if (((namespace\__loadI328U($l9 + 24)))) { goto B50; }
$l13 = 0;
$l14 = 13;
$l15 = 0;
$l16 = 1052313;
goto B49;
B50:
$l13 = (namespace\__loadI64($l9 + 48));
$l14 = (namespace\__loadI64($l9 + 40));
$l15 = (namespace\__loadI32($l9 + 36));
$l16 = (namespace\__loadI32($l9 + 32));
B49:
namespace\__storeI64($l9 + 3552, $l13);
namespace\__storeI64($l9 + 3544, $l14);
namespace\__storeI32($l9 + 3540, $l15);
namespace\__storeI32($l9 + 3536, $l16);
F2250::run(($l9 + 3584) & 0xFFFFFFFF, $l1, $l2);
if ((((namespace\__loadI328U($l9 + 3584)) !== 1))) { goto B75; }
$l17 = (namespace\__loadF64($l9 + 3592));
$l18 = (namespace\__loadF64($l9 + 3600));
$l11 = (namespace\__loadF64($l9 + 3608));
$l12 = (namespace\__loadF64($l9 + 3616));
goto B74;
B75:
if (((($l8 & 1) === 0))) { goto B90; }
if ((($l13 < 1))) { goto B93; }
namespace\f64(($l9 + 3536) & 0xFFFFFFFF);
B93:
namespace\__store24($l9 + 3536, 0, 4, 1058549);
F1387::run(($l9 + 1000) & 0xFFFFFFFF, $l1, $l2, 1);
$l17 = (namespace\__loadF64($l9 + 3504));
$l11 = ((namespace\__loadI328U($l9 + 3528))) ? ((($l17 > (0.0))) ? $l17 : $l11) : $l11;
if ((((namespace\__loadI328U($l9 + 3529)) === 0))) { goto B108; }
$l17 = (namespace\__loadF64($l9 + 3512));
$l12 = (($l17 > (0.0))) ? $l17 : $l12;
F1388::run(($l9 + 1000) & 0xFFFFFFFF);
goto B107;
B108:
F1388::run(($l9 + 1000) & 0xFFFFFFFF);
B107:
$l12 = namespace\__fdiv($l12, (0.75));
$l11 = namespace\__fdiv($l11, (0.75));
$l17 = 0.0;
$l13 = 0;
goto B89;
B90:
$l12 = namespace\__fdiv($l12, (0.75));
$l11 = namespace\__fdiv($l11, (0.75));
$l17 = 0.0;
B89:
$l18 = 0.0;
B74:
F2251::run(($l9 + 952) & 0xFFFFFFFF, $l17, $l18, $l11, $l12, $l3, ($l9 + 3536) & 0xFFFFFFFF);
if ((($l13 < 1))) { goto B133; }
namespace\f64(($l9 + 3536) & 0xFFFFFFFF);
B133:
$l16 = ($l0 + 24) & 0xFFFFFFFF;
$l13 = 7;
F251::run(($l9 + 8) & 0xFFFFFFFF, 128, 7, 4097979915);
$l14 = (namespace\__loadI64($l9 + 16));
$l19 = (namespace\__loadI32($l9 + 8));
$l15 = $l19;
while (true) {
if ((++$__bloodpdfEngineTicks & 8191) === 0) namespace\__deadline();
if ((($l13 === 0))) { goto B146; }
namespace\__fill($__bloodpdfEngineM, $l15, 0, 128);
$l13 = (\is_int($v64 = $l13 + -1) ? $v64 : namespace\__add64($l13, -1));
$l15 = ($l15 + 128) & 0xFFFFFFFF;
continue 1;
}
B146:
namespace\__fill($__bloodpdfEngineM, ($l9 + 3888) & 0xFFFFFFFF, 0, 48);
namespace\__fill($__bloodpdfEngineM, ((($l9 + 3584) & 0xFFFFFFFF) + 128) & 0xFFFFFFFF, 0, 152);
namespace\__copy($__bloodpdfEngineM, ($l9 + 3584) & 0xFFFFFFFF, $l7, 128);
namespace\__storeI328($l9 + 3980, 0);
namespace\__store24($l9 + 3864, $l14, 7, $l19);
namespace\__storeI64($l9 + 3944, 0);
namespace\__storeI64($l9 + 3952, 0);
namespace\__storeI32($l9 + 3960, 0);
namespace\__storeI32($l9 + 3976, $l5);
namespace\__storeI64($l9 + 3936, 4625196817309499392);
namespace\__storeI32($l9 + 3972, 0);
namespace\__storeI64($l9 + 3964, 0);
if ((((4096 ^ \PHP_INT_MIN) < ($l10 ^ \PHP_INT_MIN)))) { goto B172; }
F2090::run($l1, ($l9 + 3584) & 0xFFFFFFFF);
B172:
F2252::run($l1, $l2, 0, ($l9 + 3584) & 0xFFFFFFFF);
namespace\__copy($__bloodpdfEngineM, ($l9 + 552) & 0xFFFFFFFF, ($l9 + 3584) & 0xFFFFFFFF, 400);
F1641::run(($l9 + 56) & 0xFFFFFFFF, ($l9 + 952) & 0xFFFFFFFF, $l5);
$l15 = $l8 ^ 1;
F2253::run(($l9 + 56) & 0xFFFFFFFF, $l1, $l2, $l11, $l12, $l6, $l15);
if (($l15 & 1)) { goto B182; }
$l17 = (namespace\__loadF64($l1 + 264));
if ((($l17 == (16.0)))) { goto B182; }
namespace\__storeF64($l9 + 496, $l17);
B182:
namespace\__storeF64($l9 + 904, (namespace\__loadF64($l9 + 496)));
if (((namespace\__loadI328U($l9 + 542)))) { goto B193; }
if ((((namespace\__loadF64($l9 + 472)) <= (0.0)))) { goto B193; }
$l13 = 0;
$l7 = (namespace\__loadI328U($l9 + 543));
if (($l7)) { goto B201; }
F1011::run(($l9 + 3560) & 0xFFFFFFFF, $l3);
$l13 = (namespace\__loadI64($l9 + 3568));
B201:
if (($l8 & 1)) { goto B212; }
$l3 = 0;
if ((((namespace\__loadI64((($l6 + 2432) & 0xFFFFFFFF))) !== 0))) { goto B210; }
$l17 = (namespace\__loadF64($l9 + 472));
if ((($l17 < (1.0)))) { goto B211; }
goto B210;
B212:
$l3 = 0;
$l17 = (namespace\__loadF64($l9 + 472));
if (((((int)(($l17 < (1.0)))) === 0))) { goto B210; }
B211:
F1855::run(($l9 + 3560) & 0xFFFFFFFF, $l17);
$l3 = 1;
B210:
F2254::run($l1, $l2, ($l9 + 56) & 0xFFFFFFFF, $l11, $l12, ($l9 + 552) & 0xFFFFFFFF, $l6, 0, $l4, ($l9 + 3560) & 0xFFFFFFFF);
F1644::run(($l9 + 56) & 0xFFFFFFFF);
$t51 = namespace\__loadI32($l9 + 832);
$t52 = namespace\__loadI64($l9 + 840);
$t53 = namespace\__loadI64($l9 + 848);
F2255::run($t51, $t52, $t53);
namespace\__zero24($l9 + 832);
$l15 = ($l9 + 856) & 0xFFFFFFFF;
if ((((namespace\__loadI64($l9 + 872)) === 0))) { goto B244; }
namespace\f80((namespace\__loadI6432U($l9 + 856)));
B244:
namespace\__zero24($l15);
$l15 = ($l9 + 880) & 0xFFFFFFFF;
if ((((namespace\__loadI64($l9 + 896)) === 0))) { goto B255; }
namespace\f80((namespace\__loadI6432U($l9 + 880)));
B255:
namespace\__zero24($l15);
if ((($l3 === 0))) { goto B265; }
F2256::run(($l9 + 3560) & 0xFFFFFFFF, $l13);
B265:
if (($l7)) { goto B270; }
F1482::run(($l9 + 3560) & 0xFFFFFFFF);
B270:
namespace\__storeI64($l0 + 16, (namespace\__loadI64($l9 + 3576)));
namespace\__storeI64($l0 + 8, (namespace\__loadI64($l9 + 3568)));
namespace\__storeI64($l0, (namespace\__loadI64($l9 + 3560)));
namespace\__storeI64($l16, (namespace\__loadI64($l9 + 808)));
namespace\__storeI64($l16 + 8, (namespace\__loadI64($l9 + 816)));
namespace\__storeI64($l16 + 16, (namespace\__loadI64($l9 + 824)));
namespace\__storeI64($l9 + 808, 0);
namespace\__storeI64($l9 + 816, 0);
namespace\__storeI64($l9 + 824, 0);
F2257::run(($l9 + 552) & 0xFFFFFFFF);
goto B23;
B193:
F1644::run(($l9 + 56) & 0xFFFFFFFF);
F2257::run(($l9 + 552) & 0xFFFFFFFF);
namespace\__fill($__bloodpdfEngineM, $l0, 0, 48);
B23:
$__bloodpdfEngineG0 = ($l9 + 3984) & 0xFFFFFFFF;
}
}
