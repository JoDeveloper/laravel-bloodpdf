<?php
namespace JoDeveloper\LaravelPdf\Generated\Engine;
final class F1016 {
public static function run($l0, $l1, $l2, $l3, $l4, $l5, $l6, $l7, $l8, $l9, $l10, $l11, $l12, $l13, $l14, $l15, $l16) {
global $__bloodpdfEngineTicks;
global $__bloodpdfEngineM, $__bloodpdfEngineN;
global $__bloodpdfEngineG0;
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
$l34 = 0;
$l35 = 0;
$l36 = 0;
$l37 = 0;
$l38 = 0;
$l39 = 0;
$l40 = 0;
$l41 = 0.0;
$l17 = ($__bloodpdfEngineG0 - 48) & 0xFFFFFFFF;
$__bloodpdfEngineG0 = $l17;
$l18 = 0;
while (true) {
if ((++$__bloodpdfEngineTicks & 8191) === 0) namespace\__deadline();
if ((($l18 === $l1))) { goto B30; }
if (($addr = $l4 + 392) < 0 || $addr + 8 > $__bloodpdfEngineN) namespace\__oob($addr);
$t1 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
$l19 = (namespace\__loadI32((($l0 + (((($l18 & 0xFFFFFFFF)) << (2 & 31)) & 0xFFFFFFFF)) & 0xFFFFFFFF)));
if ((!(($l19 ^ \PHP_INT_MIN) < ($t1 ^ \PHP_INT_MIN)))) { goto B29; }
$l18 = (\is_int($v64 = $l18 + 1) ? $v64 : namespace\__add64($l18, 1));
if (($addr = $l4 + 384) < 0 || $addr + 4 > $__bloodpdfEngineN) namespace\__oob($addr);
$l20 = ((\unpack('V', $__bloodpdfEngineM, $addr)[1]) + ((($l19 * 144) & 0xFFFFFFFF))) & 0xFFFFFFFF;
$l21 = (namespace\__loadI64((($l20 + 112) & 0xFFFFFFFF)));
if ((($l21 === 0))) { goto B42; }
$l22 = (namespace\__loadI32($l20 + 104));
if ((($l7 === 0))) { continue 1; }
$l23 = 0;
while (true) {
if ((++$__bloodpdfEngineTicks & 8191) === 0) namespace\__deadline();
if ((($l23 === $l21))) { goto B42; }
$l24 = ($l22 + (namespace\__mul32((($l23 & 0xFFFFFFFF)), 48))) & 0xFFFFFFFF;
$l25 = ($l24 + 24) & 0xFFFFFFFF;
F284::run($l17, $l25);
$l26 = (namespace\__loadI64($l17 + 16));
namespace\__storeI64($l17 + 40, $l26);
namespace\__storeI64($l17 + 32, (namespace\__loadI64($l17 + 8)));
namespace\__storeI64($l17 + 24, (namespace\__loadI64($l17)));
if (((((namespace\f325(($l17 + 24) & 0xFFFFFFFF, 1241232)) & 1) === 0))) { goto B71; }
$l27 = 1;
if ((($l26 >= 1))) { goto B70; }
goto B69;
B71:
if (((((namespace\f325(($l17 + 24) & 0xFFFFFFFF, 1219504)) & 1) === 0))) { goto B80; }
$l27 = 1;
if ((($l26 >= 1))) { goto B70; }
goto B69;
B80:
$l27 = (namespace\f325(($l17 + 24) & 0xFFFFFFFF, 1219528));
if ((($l26 < 1))) { goto B69; }
B70:
namespace\f64(($l17 + 24) & 0xFFFFFFFF);
B69:
$l23 = (\is_int($v64 = $l23 + 1) ? $v64 : namespace\__add64($l23, 1));
$l28 = ($l24 + 16) & 0xFFFFFFFF;
$l29 = ($l24 + 8) & 0xFFFFFFFF;
$l30 = $l27 & 1;
$l26 = $l7;
while (true) {
if ((++$__bloodpdfEngineTicks & 8191) === 0) namespace\__deadline();
$l31 = (\is_int($v64 = $l26 + -1) ? $v64 : namespace\__add64($l26, -1));
if ((($l26 < 1))) { continue 3; }
$l32 = ($l6 + (namespace\__mul32((($l31 & 0xFFFFFFFF)), 56))) & 0xFFFFFFFF;
$l26 = (namespace\__loadI64($l28));
$t23 = namespace\__loadI64($l29);
$l27 = (int)(($l26 < -6917529027641081856));
$l33 = ($l27) ? (((($l26 >> 56) & 255)) & 31) : $t23;
if ((($l33 === 0))) { goto B109; }
$l26 = (namespace\__loadI64((($l32 + 16) & 0xFFFFFFFF)));
$t26 = namespace\__loadI64((($l32 + 8) & 0xFFFFFFFF));
if (((((($l26 < -6917529027641081856)) ? (((($l26 >> 56) & 255)) & 31) : $t26) === 0))) { goto B107; }
namespace\f968(($l17 + 24) & 0xFFFFFFFF, $l32);
$t28 = namespace\__loadI32($l24);
$l34 = ($l27) ? $l24 : $t28;
$l35 = ($l33 & 0xFFFFFFFF);
$l36 = (namespace\__loadI64($l17 + 40));
$l37 = (namespace\__loadI64($l17 + 32));
$l26 = $l37;
$l38 = (namespace\__loadI32($l17 + 24));
$l27 = $l38;
while (true) {
if ((++$__bloodpdfEngineTicks & 8191) === 0) namespace\__deadline();
if ((($l26 === 0))) { goto B108; }
$l39 = (namespace\__loadI64((($l27 + 16) & 0xFFFFFFFF)));
$t34 = namespace\__loadI64((($l27 + 8) & 0xFFFFFFFF));
$l40 = (int)(($l39 < -6917529027641081856));
if ((((($l40) ? (((($l39 >> 56) & 255)) & 31) : $t34) !== $l33))) { goto B139; }
$t36 = namespace\__loadI32($l27);
if ((((namespace\f21(($l40) ? $l27 : $t36, $l34, $l35)) === 0))) { goto B138; }
B139:
$l26 = (\is_int($v64 = $l26 + -1) ? $v64 : namespace\__add64($l26, -1));
$l27 = ($l27 + 24) & 0xFFFFFFFF;
continue 1;
B138:
break;
}
namespace\f315($l38, $l37, $l36);
B109:
if (($l30)) { goto B160; }
$l27 = (namespace\__loadI328U($l32 + 52));
goto B159;
B160:
$l27 = 1;
$l26 = $l31;
if ((((namespace\__loadI328U($l32 + 52)) !== 1))) { continue 1; }
B159:
$t43 = namespace\__loadF64($l32 + 24);
$t44 = namespace\__loadF64($l32 + 32);
$l41 = (namespace\__loadF64($l32 + 40));
if (((((F1031::run($l25, $t43, $t44, (($l41 > (0.0))) ? $l41 : (12.0), 1, $l27, 0)) & 1) === 0))) { continue 3; }
continue 2;
B108:
namespace\f315($l38, $l37, $l36);
B107:
$l26 = $l31;
continue 1;
}
break;
}
B42:
if (($addr = $l20 + 139) < 0 || $addr + 1 > $__bloodpdfEngineN) namespace\__oob($addr);
if (((\ord($__bloodpdfEngineM[$addr])))) { goto B190; }
namespace\__storeI32($l17 + 24, 32768);
if (((((F1032::run($l2, $l3, $l5, $l20, 0, ($l17 + 24) & 0xFFFFFFFF)) & 1) === 0))) { continue 1; }
B190:
if (($addr = $l20 + 137) < 0 || $addr + 1 > $__bloodpdfEngineN) namespace\__oob($addr);
if ((((\ord($__bloodpdfEngineM[$addr])) !== 1))) { goto B200; }
namespace\__storeI328($l16, 1);
B200:
$l27 = $l8;
if (($addr = $l20 + 76) < 0 || $addr + 1 > $__bloodpdfEngineN) namespace\__oob($addr);
$t55 = (\ord($__bloodpdfEngineM[$addr]));
if ($t55 === 0) { goto B208; } elseif ($t55 === 1) { goto B215; } elseif ($t55 === 2) { goto B214; } elseif ($t55 === 3) { goto B213; } elseif ($t55 === 4) { goto B212; } elseif ($t55 === 5) { goto B211; } elseif ($t55 === 6) { goto B210; } elseif ($t55 === 7) { goto B209; } else { goto B208; }
B215:
$l27 = $l9;
goto B208;
B214:
$l27 = $l10;
goto B208;
B213:
$l27 = $l11;
goto B208;
B212:
$l27 = $l12;
goto B208;
B211:
$l27 = $l13;
goto B208;
B210:
$l27 = $l14;
goto B208;
B209:
$l27 = $l15;
B208:
namespace\__storeI32((namespace\f69($l27, 4, 2331014567)), $l19);
continue 1;
}
B30:
$__bloodpdfEngineG0 = ($l17 + 48) & 0xFFFFFFFF;
return;
B29:
namespace\f48(1165507283, 12);
namespace\__trap();
}
}
