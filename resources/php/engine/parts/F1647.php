<?php
namespace JoDeveloper\LaravelPdf\Generated\Engine;
final class F1647 {
public static function run($l0, $l1, $l2, $l3, $l4, $l5, $l6) {
global $__bloodpdfEngineTicks;
global $__bloodpdfEngineM, $__bloodpdfEngineN;
global $__bloodpdfEngineG0;
$l9 = 0.0;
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
$l7 = ($__bloodpdfEngineG0 - 7728) & 0xFFFFFFFF;
$__bloodpdfEngineG0 = $l7;
$l8 = (namespace\__loadI64($l0 + 2864));
if ((($l8 === 0))) { goto B25; }
$l9 = (namespace\__loadF64($l0 + 4592));
$l10 = (namespace\__loadI32($l0 + 2856));
if (((((int)(((namespace\__loadI64($l0 + 2872)) === 0))) === 0))) { goto B34; }
namespace\__store24($l7 + 4032, 0, $l8, $l10);
F749::run(($l7 + 4032) & 0xFFFFFFFF, $l8, $l8, 3408609177);
$l10 = (namespace\__loadI32($l7 + 4032));
$l8 = (namespace\__loadI64($l7 + 4040));
namespace\__store24($l0 + 2856, (namespace\__loadI64($l7 + 4048)), $l8, $l10);
B34:
$l11 = (int)(($l9 > (0.0)));
namespace\__storeI64($l7 + 7704, 0);
namespace\__storeI64($l7 + 7712, 0);
namespace\__storeI64($l7 + 7720, 0);
$l12 = ($l0 + 1304) & 0xFFFFFFFF;
$l13 = ($l0 + 2144) & 0xFFFFFFFF;
$l14 = ($l0 + 1896) & 0xFFFFFFFF;
$l15 = ($l0 + 2616) & 0xFFFFFFFF;
F750::run(($l7 + 4032) & 0xFFFFFFFF, $l10, $l12, $l13, $l14, $l15, $l6, 0);
$l16 = 4294967295;
$l17 = (namespace\__loadI64($l7 + 5656));
if ((!(($l1 ^ \PHP_INT_MIN) < ($l17 ^ \PHP_INT_MIN)))) { goto B63; }
$l16 = (namespace\__loadI32((((((namespace\__loadI32($l7 + 5648)) + ((($l1 * 28) & 0xFFFFFFFF))) & 0xFFFFFFFF) + 4) & 0xFFFFFFFF)));
B63:
$l3 = ($l11) ? $l9 : $l3;
$l18 = ($l7 + 7184) & 0xFFFFFFFF;
$l19 = ($l7 + 7056) & 0xFFFFFFFF;
$l20 = ($l7 + 6032) & 0xFFFFFFFF;
$l21 = ($l7 + 7112) & 0xFFFFFFFF;
while (true) {
if ((++$__bloodpdfEngineTicks & 8191) === 0) namespace\__deadline();
$l1 = $l16;
if ((($l1 === 4294967295))) { goto B77; }
$l8 = $l1;
if ((($l1 < $l2))) { goto B84; }
if ((!(($l8 ^ \PHP_INT_MIN) < ($l17 ^ \PHP_INT_MIN)))) { goto B24; }
if ((((namespace\__loadI328U((((((namespace\__loadI32($l7 + 5648)) + ((($l1 * 28) & 0xFFFFFFFF))) & 0xFFFFFFFF) + 26) & 0xFFFFFFFF))) !== 1))) { goto B84; }
$l16 = 0;
$t19 = namespace\__loadI64($l7 + 5456);
if ((!(($l8 ^ \PHP_INT_MIN) < ($t19 ^ \PHP_INT_MIN)))) { goto B94; }
$l16 = (namespace\__loadI32((((namespace\__loadI32($l7 + 5448)) + (($l1 << (2 & 31)) & 0xFFFFFFFF)) & 0xFFFFFFFF)));
B94:
$t23 = namespace\__loadI64($l7 + 4296);
if ((!(($l16 ^ \PHP_INT_MIN) < ($t23 ^ \PHP_INT_MIN)))) { goto B23; }
$l11 = ((namespace\__loadI32($l7 + 4288)) + ((($l16 * 3128) & 0xFFFFFFFF))) & 0xFFFFFFFF;
if ((((namespace\__loadI328U($l11 + 3035)) === 20))) { goto B84; }
$t29 = ((namespace\__loadI328U($l11 + 3036)) + 4294967294) & 0xFFFFFFFF;
if ($t29 === 0) { goto B112; } elseif ($t29 === 1) { goto B110; } else { goto B111; }
B112:
F1112::run(($l7 + 3824) & 0xFFFFFFFF, ($l7 + 4032) & 0xFFFFFFFF, $l5, $l1, $l19, 1244976, 1298688, 0, 0, 0, 0.0, 0.0, 0.0, 0.0);
namespace\__storeI328($l7 + 3927, (namespace\__loadI328U($l7 + 3927)) | 16);
namespace\f113(($l7 + 7704) & 0xFFFFFFFF, ($l7 + 3824) & 0xFFFFFFFF);
goto B84;
B111:
$l17 = (namespace\__loadI64((($l11 + 2592) & 0xFFFFFFFF)));
$t32 = namespace\__loadI64((($l11 + 2584) & 0xFFFFFFFF));
if (((((($l17 < -6917529027641081856)) ? (((($l17 >> 56) & 255)) & 31) : $t32) === 0))) { goto B123; }
$l11 = (F1358::run(($l7 + 4032) & 0xFFFFFFFF, $l5, $l1, $l16, 1244976));
F632::run(($l7 + 3720) & 0xFFFFFFFF, 0, $l16);
$l17 = (F147::run(($l7 + 3720) & 0xFFFFFFFF, $l21));
$l22 = (namespace\__loadI64($l7 + 7120));
if ((!(($l17 ^ \PHP_INT_MIN) < ($l22 ^ \PHP_INT_MIN)))) { goto B22; }
$l16 = (namespace\__loadI32($l7 + 7112));
if ((((namespace\__loadI64($l7 + 7128)) !== 0))) { goto B140; }
namespace\__store24($l7 + 48, 0, $l22, $l16);
namespace\f148(($l7 + 48) & 0xFFFFFFFF, $l22, $l22, 709401675);
namespace\__storeI32($l7 + 7116, 0);
namespace\__storeI64($l7 + 7128, (namespace\__loadI64($l7 + 64)));
namespace\__storeI64($l7 + 7120, (namespace\__loadI64($l7 + 56)));
$l16 = (namespace\__loadI32($l7 + 48));
namespace\__storeI32($l7 + 7112, $l16);
B140:
namespace\__storeI32((((($l16 + (namespace\__mul32((($l17 & 0xFFFFFFFF)), 696))) & 0xFFFFFFFF) + 684) & 0xFFFFFFFF), $l11);
namespace\f113(($l7 + 7704) & 0xFFFFFFFF, ($l7 + 3720) & 0xFFFFFFFF);
goto B84;
B123:
$l17 = (namespace\__loadI64($l7 + 7712));
F753::run(($l7 + 4032) & 0xFFFFFFFF, $l5, $l1, $l3, $l4, 1244976, 0, 0.0, ($l7 + 7704) & 0xFFFFFFFF);
$l22 = (namespace\__loadI64($l7 + 7712));
$l22 = ((($l22 ^ \PHP_INT_MIN) < ($l17 ^ \PHP_INT_MIN))) ? $l17 : $l22;
$l16 = namespace\__mul32((($l17 & 0xFFFFFFFF)), 104);
while (true) {
if ((++$__bloodpdfEngineTicks & 8191) === 0) namespace\__deadline();
if ((($l22 === $l17))) { goto B84; }
$t47 = namespace\__loadI64($l7 + 7712);
if ((!(($l17 ^ \PHP_INT_MIN) < ($t47 ^ \PHP_INT_MIN)))) { goto B21; }
$t50 = namespace\__loadI32((((((namespace\__loadI32($l7 + 7704)) + $l16) & 0xFFFFFFFF) + 88) & 0xFFFFFFFF));
F110::run(($l7 + 48) & 0xFFFFFFFF, $t50, $l20);
$t51 = namespace\__loadI64($l7 + 7712);
if ((!(($l17 ^ \PHP_INT_MIN) < ($t51 ^ \PHP_INT_MIN)))) { goto B20; }
$t53 = namespace\__loadF64($l7 + 72);
$l11 = ((namespace\__loadI32($l7 + 7704)) + $l16) & 0xFFFFFFFF;
$t55 = namespace\__loadF64($l11);
$l9 = $t53 - $t55;
if (((((int)(((\abs($l9)) > (0.0001)))) === 0))) { goto B182; }
F112::run(($l7 + 4032) & 0xFFFFFFFF, $l11, $l9, 0.0);
B182:
$l17 = (\is_int($v64 = $l17 + 1) ? $v64 : namespace\__add64($l17, 1));
$l16 = ($l16 + 104) & 0xFFFFFFFF;
continue 1;
}
B110:
F1112::run(($l7 + 3928) & 0xFFFFFFFF, ($l7 + 4032) & 0xFFFFFFFF, $l5, $l1, $l19, 1244976, 1298688, 0, 0, 0, 0.0, 0.0, 0.0, 0.0);
namespace\f113($l18, ($l7 + 3928) & 0xFFFFFFFF);
B84:
$l16 = 4294967295;
$l17 = (namespace\__loadI64($l7 + 5656));
if ((!(($l8 ^ \PHP_INT_MIN) < ($l17 ^ \PHP_INT_MIN)))) { continue 1; }
$l16 = (namespace\__loadI32((((((namespace\__loadI32($l7 + 5648)) + ((($l1 * 28) & 0xFFFFFFFF))) & 0xFFFFFFFF) + 8) & 0xFFFFFFFF)));
continue 1;
}
B77:
namespace\__copy($__bloodpdfEngineM, ($l7 + 48) & 0xFFFFFFFF, ($l7 + 4032) & 0xFFFFFFFF, 3672);
F754::run(($l7 + 48) & 0xFFFFFFFF, $l10, $l12, $l13, $l14, $l15, $l6, $l5);
namespace\__storeI64($l7 + 24, (namespace\__loadI64($l7 + 7704)));
namespace\__storeI64($l7 + 32, (namespace\__loadI64($l7 + 7712)));
namespace\__storeI64($l7 + 40, (namespace\__loadI64($l7 + 7720)));
goto B19;
B25:
namespace\__zero24($l7 + 24);
goto B19;
B24:
namespace\f48(354700837, 30);
namespace\__trap();
B23:
namespace\f48(354700837, 43);
namespace\__trap();
B22:
namespace\f48(354700837, 132);
namespace\__trap();
B21:
namespace\f48(354700837, 165);
namespace\__trap();
B20:
namespace\f48(354700837, 168);
namespace\__trap();
B19:
$t64 = namespace\__loadI32($l6);
$l8 = (namespace\__loadI64($l6 + 8));
$l1 = (($l8 === 0)) ? 1298688 : $t64;
$t66 = F1139::run($l0, $l5, $l1, $l8);
namespace\__storeI328($l7 + 15, 0);
namespace\__storeF64($l7 + 16, (namespace\__loadF64($l0 + 4712)));
$t68 = namespace\__loadF64($l0 + 4560);
$t69 = namespace\__loadF64($l0 + 4584);
F1648::run($l0, ($l7 + 24) & 0xFFFFFFFF, $t68 + $t69, ($l7 + 16) & 0xFFFFFFFF, ($l7 + 15) & 0xFFFFFFFF, $l5, $l1, $l8);
namespace\__storeF64($l0 + 4712, (namespace\__loadF64($l7 + 16)));
$__bloodpdfEngineG0 = ($l7 + 7728) & 0xFFFFFFFF;
}
}
