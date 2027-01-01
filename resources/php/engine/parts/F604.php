<?php
namespace JoDeveloper\LaravelPdf\Generated\Engine;
final class F604 {
public static function run($l0, $l1, $l2, $l3) {
global $__bloodpdfEngineTicks;
$l6 = 0;
$l7 = 0;
$l8 = 0.0;
$l9 = 0.0;
$l10 = 0.0;
$l11 = 0.0;
$l12 = 0;
$l13 = 0;
$l14 = 0.0;
$l15 = 0;
$l16 = 0;
$l17 = 0;
$l18 = 0;
$l19 = 0;
$l20 = 0.0;
$l4 = (namespace\__loadI64($l1 + 264));
$l5 = (namespace\__loadI32($l0 + 84));
if ((!(($l5 ^ \PHP_INT_MIN) < ($l4 ^ \PHP_INT_MIN)))) { goto B19; }
$l6 = (namespace\__loadI32($l1 + 256));
$l7 = ($l6 + ((($l5 * 3128) & 0xFFFFFFFF))) & 0xFFFFFFFF;
if ((((namespace\__loadI328U($l7 + 3084)) !== 2))) { goto B26; }
$s0 = (namespace\__loadF64($l0 + 24));
return $s0;
B26:
$t7 = namespace\__loadI64($l2 + 136);
$l5 = (namespace\__loadI32($l0 + 88));
if ((!(($l5 ^ \PHP_INT_MIN) < ($t7 ^ \PHP_INT_MIN)))) { goto B37; }
$l5 = ((namespace\__loadI32($l2 + 128)) + ((($l5 * 96) & 0xFFFFFFFF))) & 0xFFFFFFFF;
$l8 = (namespace\__loadF64($l5 + 80));
$l9 = (namespace\__loadF64($l5 + 64));
$l10 = (namespace\__loadF64($l5 + 48));
$l11 = (namespace\__loadF64($l5 + 32));
$l12 = (namespace\__loadI328U($l0 + 102));
if ((($l12 !== 6))) { goto B18; }
$l13 = (namespace\__loadI64((($l0 + 40) & 0xFFFFFFFF)));
if ((($l13 === 0))) { goto B18; }
$l14 = ((namespace\__loadI328U($l7 + 3079))) ? (0.0) : ($l11 + $l9);
$l15 = 0;
while (true) {
if ((++$__bloodpdfEngineTicks & 8191) === 0) namespace\__deadline();
$l5 = namespace\__mul32((($l15 & 0xFFFFFFFF)), 104);
while (true) {
if ((++$__bloodpdfEngineTicks & 8191) === 0) namespace\__deadline();
if ((($l13 === $l15))) { goto B18; }
$l16 = (namespace\__loadI32($l0 + 32));
$l17 = ($l16 + $l5) & 0xFFFFFFFF;
$l18 = (namespace\__loadI328U((($l17 + 102) & 0xFFFFFFFF)));
$t23 = ($l18 + 4294967289) & 0xFFFFFFFF;
if ($t23 === 0) { goto B77; } elseif ($t23 === 1) { goto B78; } elseif ($t23 === 2) { goto B71; } elseif ($t23 === 3) { goto B74; } else { goto B79; }
B79:
if (($l18)) { goto B71; }
$l17 = ($l16 + $l5) & 0xFFFFFFFF;
$l19 = (namespace\__loadI32((($l17 + 84) & 0xFFFFFFFF)));
if ((!(($l19 ^ \PHP_INT_MIN) < ($l4 ^ \PHP_INT_MIN)))) { goto B76; }
$l19 = ($l6 + ((($l19 * 3128) & 0xFFFFFFFF))) & 0xFFFFFFFF;
if ((((namespace\__loadI328U((($l19 + 3035) & 0xFFFFFFFF))) !== 17))) { goto B75; }
if ((((namespace\__loadI328U((($l19 + 3094) & 0xFFFFFFFF))) === 0))) { goto B77; }
goto B75;
B78:
if ((((namespace\__loadI64((($l17 + 40) & 0xFFFFFFFF))) === 0))) { goto B104; }
$l5 = (namespace\__loadI32($l17 + 32));
goto B73;
B104:
if ((((namespace\__loadI328U((($l17 + 103) & 0xFFFFFFFF))) !== 1))) { goto B75; }
$l20 = 20.0;
goto B72;
B77:
$l15 = (\is_int($v64 = $l15 + 1) ? $v64 : namespace\__add64($l15, 1));
$t36 = namespace\__loadF64($l17 + 24);
$l14 = $l14 + $t36;
continue 2;
B76:
namespace\f48(961735950, 70);
namespace\__trap();
B75:
if ((($l18 !== 10))) { goto B71; }
B74:
$l5 = ($l16 + $l5) & 0xFFFFFFFF;
B73:
$l20 = (namespace\__loadF64($l5 + 24));
B72:
$l14 = $l14 + $l20;
if (((((int)(($l14 > (0.0)))) === 0))) { goto B18; }
$l9 = (namespace\__loadF64($l0 + 24));
if ((($l9 < $l3))) { goto B137; }
if ((($l3 != $l3))) { goto B137; }
if ((($l9 == $l3))) { goto B144; }
$l9 = $l3;
goto B137;
B144:
$l9 = \unpack('e', \pack('q', ((\unpack('q', \pack('e', $l3))[1]) | (\unpack('q', \pack('e', $l9))[1]))))[1];
B137:
if ((($l14 < $l9))) { goto B17; }
if ((($l9 != $l9))) { goto B17; }
if ((($l14 == $l9))) { goto B156; }
$s0 = $l9;
return $s0;
B156:
$l14 = \unpack('e', \pack('q', ((\unpack('q', \pack('e', $l9))[1]) | (\unpack('q', \pack('e', $l14))[1]))))[1];
goto B17;
B71:
$l15 = (\is_int($v64 = $l15 + 1) ? $v64 : namespace\__add64($l15, 1));
$l5 = ($l5 + 104) & 0xFFFFFFFF;
continue 1;
}
break;
}
B37:
namespace\f48(961735950, 19);
namespace\__trap();
B19:
namespace\f48(961735950, 1);
namespace\__trap();
B18:
$l14 = (namespace\__loadF64($l0 + 24));
if ((($l14 <= $l3))) { goto B17; }
if (((F572::run($l0)) & 1)) { goto B185; }
if (((((int)(((namespace\__loadI64((($l0 + 40) & 0xFFFFFFFF))) === 0))) === 0))) { goto B184; }
goto B183;
B185:
$l15 = (namespace\__loadI64((($l0 + 40) & 0xFFFFFFFF)));
if ((($l15 === 0))) { goto B183; }
$l5 = (namespace\__loadI32($l7 + 2996));
$l13 = ((($l5 > 1)) ? $l5 : 1);
$l15 = ((($l15 ^ \PHP_INT_MIN) < ($l13 ^ \PHP_INT_MIN))) ? $l15 : $l13;
$l14 = $l11 + $l9;
$l0 = ((namespace\__loadI32($l0 + 32)) + 24) & 0xFFFFFFFF;
while (true) {
if ((++$__bloodpdfEngineTicks & 8191) === 0) namespace\__deadline();
if ((($l15 === 0))) { goto B205; }
$l15 = (\is_int($v64 = $l15 + -1) ? $v64 : namespace\__add64($l15, -1));
$t58 = namespace\__loadF64($l0);
$l14 = $l14 + $t58;
$l0 = ($l0 + 104) & 0xFFFFFFFF;
continue 1;
}
B205:
if ((($l14 < $l3))) { goto B17; }
if ((($l3 != $l3))) { goto B17; }
if ((($l14 != $l3))) { goto B182; }
$s0 = \unpack('e', \pack('q', ((\unpack('q', \pack('e', $l3))[1]) | (\unpack('q', \pack('e', $l14))[1]))))[1];
return $s0;
B184:
$l0 = (namespace\__loadI32($l0 + 32));
if (((($l12 & 14) !== 4))) { goto B229; }
$l14 = (F604::run($l0, $l1, $l2, $l3));
goto B228;
B229:
$l14 = (namespace\__loadF64($l0 + 24));
B228:
$l14 = ($l11 + $l9) + $l14;
if ((($l14 < $l3))) { goto B17; }
if ((($l3 != $l3))) { goto B17; }
if ((($l14 != $l3))) { goto B182; }
$s0 = \unpack('e', \pack('q', ((\unpack('q', \pack('e', $l3))[1]) | (\unpack('q', \pack('e', $l14))[1]))))[1];
return $s0;
B183:
if (($l12)) { goto B249; }
if (((F168::run($l7)) & 1)) { goto B249; }
if ((((namespace\__loadI64((($l7 + 1936) & 0xFFFFFFFF))) !== 0))) { goto B249; }
if (((F546::run($l7)) & 1)) { goto B249; }
if (((namespace\__loadI328U($l7 + 3038)))) { goto B249; }
if ((((namespace\__loadF64($l7 + 2792)) < (0.999)))) { goto B249; }
if (((namespace\__loadI3216U($l0 + 100)))) { goto B267; }
$l3 = $l11 + $l9;
$l3 = (($l3 > (0.0))) ? $l3 : (0.0);
if ((($l14 < $l3))) { goto B17; }
if ((($l3 != $l3))) { goto B17; }
if ((($l14 == $l3))) { goto B277; }
$s0 = $l3;
return $s0;
B277:
$s0 = \unpack('e', \pack('q', ((\unpack('q', \pack('e', $l3))[1]) | (\unpack('q', \pack('e', $l14))[1]))))[1];
return $s0;
B267:
if ((((namespace\__loadI328U($l7 + 3050)) !== 1))) { goto B287; }
$t87 = namespace\__loadF64($l7 + 2808);
$t88 = namespace\__loadF64($l7 + 2816);
$l20 = $t87 * $t88;
goto B286;
B287:
$l20 = (namespace\__loadF64($l7 + 2816));
B286:
$l9 = ($l11 + $l9) + $l20;
if (((((int)(($l14 > (($l8 + ($l10 + $l9)) + (0.5))))) === 0))) { goto B249; }
if ((($l14 < $l9))) { goto B17; }
if ((($l9 != $l9))) { goto B17; }
if ((($l14 == $l9))) { goto B306; }
$s0 = $l9;
return $s0;
B306:
$s0 = \unpack('e', \pack('q', ((\unpack('q', \pack('e', $l9))[1]) | (\unpack('q', \pack('e', $l14))[1]))))[1];
return $s0;
B249:
if ((($l14 < $l3))) { goto B17; }
if ((($l3 != $l3))) { goto B17; }
if ((($l14 != $l3))) { goto B182; }
$s0 = \unpack('e', \pack('q', ((\unpack('q', \pack('e', $l3))[1]) | (\unpack('q', \pack('e', $l14))[1]))))[1];
return $s0;
B182:
$s0 = $l3;
return $s0;
B17:
return $l14;
}
}
