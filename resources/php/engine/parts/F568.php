<?php
namespace JoDeveloper\LaravelPdf\Generated\Engine;
final class F568 {
public static function run($l0, $l1, $l2, $l3) {
global $__bloodpdfEngineTicks;
global $__bloodpdfEngineM, $__bloodpdfEngineN;
global $__bloodpdfEngineG0;
$l5 = 0;
$l6 = 0.0;
$l7 = 0;
$l8 = 0;
$l9 = 0;
$l10 = 0.0;
$l11 = 0.0;
$l12 = 0;
$l13 = 0;
$l14 = 0.0;
$l15 = 0.0;
$l16 = 0.0;
$l17 = 0.0;
$l18 = 0.0;
$l4 = ($__bloodpdfEngineG0 - 48) & 0xFFFFFFFF;
$__bloodpdfEngineG0 = $l4;
if (($addr = $l1 + 736) < 0 || $addr + 8 > $__bloodpdfEngineN) namespace\__oob($addr);
$t0 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
if (($addr = $l0 + 84) < 0 || $addr + 4 > $__bloodpdfEngineN) namespace\__oob($addr);
$l5 = (\unpack('V', $__bloodpdfEngineM, $addr)[1]);
if ((!(($l5 ^ \PHP_INT_MIN) < ($t0 ^ \PHP_INT_MIN)))) { goto B21; }
$l6 = 0.0;
if (($addr = $l1 + 728) < 0 || $addr + 4 > $__bloodpdfEngineN) namespace\__oob($addr);
$l7 = ((\unpack('V', $__bloodpdfEngineM, $addr)[1]) + ((($l5 * 3152) & 0xFFFFFFFF))) & 0xFFFFFFFF;
$l8 = (namespace\__loadI64((($l7 + 2376) & 0xFFFFFFFF)));
$t5 = namespace\__loadI64((($l7 + 2368) & 0xFFFFFFFF));
if (((((($l8 < -6917529027641081856)) ? (((($l8 >> 56) & 255)) & 31) : $t5) !== 0))) { goto B19; }
if (($addr = $l7 + 3060) < 0 || $addr + 1 > $__bloodpdfEngineN) namespace\__oob($addr);
if ((((\ord($__bloodpdfEngineM[$addr])) === 3))) { goto B19; }
$l6 = 0.0;
if (($addr = $l0 + 106) < 0 || $addr + 1 > $__bloodpdfEngineN) namespace\__oob($addr);
$l5 = (\ord($__bloodpdfEngineM[$addr]));
$t10 = ($l5 + 4294967293) & 0xFFFFFFFF;
if ($t10 === 0) { goto B45; } elseif ($t10 === 1) { goto B44; } elseif ($t10 === 2) { goto B44; } elseif ($t10 === 3) { goto B44; } elseif ($t10 === 4) { goto B43; } elseif ($t10 === 5) { goto B43; } elseif ($t10 === 6) { goto B43; } elseif ($t10 === 7) { goto B43; } else { goto B44; }
B45:
$t11 = namespace\__loadI32($l1 + 4352);
$l8 = (namespace\__loadI64($l1 + 4360));
F446::run($l4, $l0, ($l1 + 3024) & 0xFFFFFFFF, (($l8 === 0)) ? 1299584 : $t11, $l8);
$t13 = namespace\__loadF64($l4);
$t14 = namespace\__loadF64($l4 + 16);
$l6 = $t13 + $t14;
goto B43;
B44:
if (($addr = $l0) < 0 || $addr + 8 > $__bloodpdfEngineN) namespace\__oob($addr);
$t15 = \unpack('e', $__bloodpdfEngineM, $addr)[1];
if (($addr = $l0 + 16) < 0 || $addr + 8 > $__bloodpdfEngineN) namespace\__oob($addr);
$t16 = \unpack('e', $__bloodpdfEngineM, $addr)[1];
$l6 = $t15 + $t16;
B43:
if ((($l2 > 255))) { goto B20; }
if (($addr = $l7 + 3063) < 0 || $addr + 1 > $__bloodpdfEngineN) namespace\__oob($addr);
if (((\ord($__bloodpdfEngineM[$addr])))) { goto B20; }
if ((($l5 === 11))) { goto B74; }
if (($l5)) { goto B73; }
B74:
$l5 = ($l1 + 2776) & 0xFFFFFFFF;
$t22 = namespace\__loadI6416U($l0 + 104);
$l8 = (namespace\__loadI6432U($l0 + 100));
$l9 = (\is_int($v64 = $t22 + $l8) ? $v64 : namespace\__add64($t22, $l8));
while (true) {
if ((++$__bloodpdfEngineTicks & 8191) === 0) namespace\__deadline();
if ((($l9 === $l8))) { goto B73; }
$l10 = (F570::run($l5, $l8));
$l11 = (F126::run($l5, $l8));
$l8 = (\is_int($v64 = $l8 + 1) ? $v64 : namespace\__add64($l8, 1));
$l10 = $l10 + $l11;
if ((($l6 > $l10))) { continue 1; }
if ((($l10 != $l10))) { continue 1; }
$l6 = (($l6 == $l10)) ? (\unpack('e', \pack('q', ((\unpack('q', \pack('e', $l10))[1]) & (\unpack('q', \pack('e', $l6))[1]))))[1]) : $l10;
continue 1;
}
B73:
$l12 = ($l2 + 1) & 0xFFFFFFFF;
if (($addr = $l0 + 40) < 0 || $addr + 8 > $__bloodpdfEngineN) namespace\__oob($addr);
$l13 = (\unpack('P', $__bloodpdfEngineM, $addr)[1]);
$l8 = 0;
$l3 = $l3 & 1;
while (true) {
if ((++$__bloodpdfEngineTicks & 8191) === 0) namespace\__deadline();
$l5 = namespace\__mul32((($l8 & 0xFFFFFFFF)), 112);
while (true) {
if ((++$__bloodpdfEngineTicks & 8191) === 0) namespace\__deadline();
$l9 = $l8;
if ((($l13 === $l9))) { goto B20; }
if (($addr = $l0 + 32) < 0 || $addr + 4 > $__bloodpdfEngineN) namespace\__oob($addr);
$l2 = (\unpack('V', $__bloodpdfEngineM, $addr)[1]);
if ((($l3 === 0))) { goto B113; }
$l8 = (\is_int($v64 = $l9 + 1) ? $v64 : namespace\__add64($l9, 1));
$l2 = ($l2 + $l5) & 0xFFFFFFFF;
$l5 = ($l5 + 112) & 0xFFFFFFFF;
if (((namespace\__loadI328U((($l2 + 107) & 0xFFFFFFFF))) & 16)) { continue 1; }
break;
}
$l8 = (\is_int($v64 = $l9 + 1) ? $v64 : namespace\__add64($l9, 1));
goto B112;
B113:
$l8 = (\is_int($v64 = $l9 + 1) ? $v64 : namespace\__add64($l9, 1));
$l2 = ($l2 + $l5) & 0xFFFFFFFF;
B112:
$l10 = (F568::run($l2, $l1, $l12, 0));
if ((($l6 > $l10))) { continue 1; }
if ((($l10 != $l10))) { continue 1; }
$l6 = (($l6 == $l10)) ? (\unpack('e', \pack('q', ((\unpack('q', \pack('e', $l10))[1]) & (\unpack('q', \pack('e', $l6))[1]))))[1]) : $l10;
continue 1;
}
B21:
namespace\f48(11045740, 2);
namespace\__trap();
B20:
if (((((F164::run($l7)) & 1) === 0))) { goto B19; }
$l10 = (namespace\__loadF64($l0 + 16));
if (((((int)(($l10 > (0.0)))) === 0))) { goto B19; }
F571::run($l4, $l7, $l0);
$l14 = (namespace\__loadF64($l0 + 8));
$l15 = (namespace\__loadF64($l0));
$l10 = $l10 + $l15;
if ((($l10 > $l6))) { goto B161; }
if ((($l6 != $l6))) { goto B161; }
if ((($l10 == $l6))) { goto B169; }
$l10 = $l6;
goto B161;
B169:
$l10 = \unpack('e', \pack('q', ((\unpack('q', \pack('e', $l6))[1]) & (\unpack('q', \pack('e', $l10))[1]))))[1];
B161:
$l16 = (namespace\__loadF64($l4 + 32));
$l6 = (namespace\__loadF64($l4));
$l17 = $l10 * $l6;
$t49 = namespace\__loadF64($l0 + 24);
$l18 = (namespace\__loadF64($l4 + 16));
$l10 = ($l14 + $t49) * $l18;
$l11 = $l16 + ($l17 + $l10);
$l6 = $l15 * $l6;
$l10 = $l16 + ($l6 + $l10);
$l14 = $l14 * $l18;
$l6 = $l16 + ($l6 + $l14);
$l16 = $l16 + ($l17 + $l14);
if ((($l6 > $l16))) { goto B189; }
if ((($l16 != $l16))) { goto B189; }
if ((($l6 == $l16))) { goto B197; }
$l6 = $l16;
goto B189;
B197:
$l6 = \unpack('e', \pack('q', ((\unpack('q', \pack('e', $l16))[1]) & (\unpack('q', \pack('e', $l6))[1]))))[1];
B189:
if ((($l10 > $l11))) { goto B205; }
if ((($l11 != $l11))) { goto B205; }
if ((($l10 == $l11))) { goto B210; }
$l10 = $l11;
goto B205;
B210:
$l10 = \unpack('e', \pack('q', ((\unpack('q', \pack('e', $l11))[1]) & (\unpack('q', \pack('e', $l10))[1]))))[1];
B205:
if ((($l6 > $l10))) { goto B19; }
if ((($l10 != $l10))) { goto B19; }
if ((($l6 == $l10))) { goto B222; }
$l6 = $l10;
goto B19;
B222:
$l6 = \unpack('e', \pack('q', ((\unpack('q', \pack('e', $l10))[1]) & (\unpack('q', \pack('e', $l6))[1]))))[1];
B19:
$__bloodpdfEngineG0 = ($l4 + 48) & 0xFFFFFFFF;
return $l6;
}
}
