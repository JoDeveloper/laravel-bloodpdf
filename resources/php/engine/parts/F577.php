<?php
namespace JoDeveloper\LaravelPdf\Generated\Engine;
final class F577 {
public static function run($l0, $l1, $l2, $l3, $l4) {
global $__bloodpdfEngineTicks;
$l5 = 0.0;
$l6 = 0.0;
$l7 = 0;
$l8 = 0;
$l9 = 0;
$l10 = 0;
$l11 = 0;
$l12 = 0;
$l13 = 0;
$l14 = 0;
$l15 = 0.0;
$l16 = 0.0;
$l17 = 0.0;
$l18 = 0;
$l19 = 0;
$l20 = 0;
$l21 = 0;
$l22 = 0.0;
$l23 = 0.0;
$l24 = 0.0;
$l25 = 0.0;
$l26 = 0;
$l27 = 0;
$l28 = 0.0;
while (true) {
if ((++$__bloodpdfEngineTicks & 8191) === 0) namespace\__deadline();
if ((($l4 > 255))) { goto B27; }
$l5 = (namespace\__loadF64($l0 + 24));
$l6 = $l1 + (0.02);
if ((($l5 <= $l6))) { goto B27; }
if (((((int)(($l1 <= (0.02)))) === 0))) { goto B40; }
if (($l4)) { goto B40; }
$s0 = 1;
return $s0;
B40:
$l7 = (namespace\__loadI64($l2 + 264));
$l8 = (namespace\__loadI32($l0 + 84));
if ((!(($l8 ^ \PHP_INT_MIN) < ($l7 ^ \PHP_INT_MIN)))) { goto B51; }
$l9 = (namespace\__loadI32($l2 + 256));
$l10 = 1;
$l11 = (namespace\__loadI328U($l0 + 102));
if (((F580::run($l11)) & 1)) { goto B26; }
$l12 = ($l9 + ((($l8 * 3128) & 0xFFFFFFFF))) & 0xFFFFFFFF;
if ((((namespace\__loadI328U($l12 + 3084)) === 2))) { goto B26; }
$l10 = 0;
$t14 = $l11;
if ($t14 === 0) { goto B71; } elseif ($t14 === 1) { goto B26; } elseif ($t14 === 2) { goto B26; } elseif ($t14 === 3) { goto B26; } elseif ($t14 === 4) { goto B71; } else { goto B26; }
B71:
if (((namespace\__loadI328U($l12 + 3085)))) { goto B27; }
$l13 = (namespace\__loadI64($l3 + 136));
$l10 = (namespace\__loadI32($l0 + 88));
if ((!(($l10 ^ \PHP_INT_MIN) < ($l13 ^ \PHP_INT_MIN)))) { goto B78; }
$l14 = (namespace\__loadI32($l3 + 128));
$l10 = ($l14 + ((($l10 * 96) & 0xFFFFFFFF))) & 0xFFFFFFFF;
$t21 = namespace\__loadF64($l10 + 32);
$t22 = namespace\__loadF64($l10 + 64);
$l15 = $t21 + $t22;
$l16 = (namespace\__loadF64($l10 + 80));
$l17 = (namespace\__loadF64($l10 + 48));
$l8 = ($l0 + 40) & 0xFFFFFFFF;
if ((((namespace\__loadI64($l8)) !== 0))) { goto B95; }
if ((((namespace\__loadI3216U($l0 + 100)) === 0))) { goto B101; }
if ((((namespace\__loadI328U($l12 + 3050)) !== 1))) { goto B105; }
$t31 = namespace\__loadF64($l12 + 2808);
$t32 = namespace\__loadF64($l12 + 2816);
$l1 = $t31 * $t32;
goto B100;
B105:
$l1 = (namespace\__loadF64($l12 + 2816));
goto B100;
B101:
$l1 = ((F564::run($l12)) & 1) ? (0.0) : ($l17 + $l16);
B100:
$s0 = (int)((($l15 + $l1) > $l6));
return $s0;
B95:
$l18 = (F603::run($l0, $l2));
$l19 = (int)(($l11 !== 4));
if (($l19)) { goto B129; }
if (((($l18 & 1) === 0))) { goto B128; }
B129:
if (($l18 & 1)) { goto B127; }
goto B48;
B128:
if (((($l17 + $l16) <= (0.0)))) { goto B126; }
goto B50;
B127:
if (((F790::run($l0, $l2)) & 1)) { goto B49; }
B126:
if (((F564::run($l12)) & 1)) { goto B50; }
$l20 = (namespace\__loadI64($l8));
$l21 = 0;
$l22 = (namespace\__loadF64($l0 + 8));
$l23 = $l22;
$l24 = $l22;
while (true) {
if ((++$__bloodpdfEngineTicks & 8191) === 0) namespace\__deadline();
$l25 = $l24;
$l10 = ((namespace\__mul32((($l21 & 0xFFFFFFFF)), 104)) + 84) & 0xFFFFFFFF;
while (true) {
if ((++$__bloodpdfEngineTicks & 8191) === 0) namespace\__deadline();
if ((($l20 === $l21))) { goto B165; }
$l21 = (\is_int($v64 = $l21 + 1) ? $v64 : namespace\__add64($l21, 1));
$l26 = (namespace\__loadI32($l0 + 32));
$l11 = ($l26 + $l10) & 0xFFFFFFFF;
$l27 = ($l10 + 104) & 0xFFFFFFFF;
$l10 = $l27;
if (((F791::run((namespace\__loadI32($l11)), $l2)) & 1)) { continue 1; }
break;
}
$l10 = ((($l26 + $l27) & 0xFFFFFFFF) + 4294967108) & 0xFFFFFFFF;
$l11 = (namespace\__loadI32($l10 + 88));
if ((!(($l11 ^ \PHP_INT_MIN) < ($l13 ^ \PHP_INT_MIN)))) { goto B164; }
$t53 = namespace\__loadF64($l10 + 8);
$t54 = namespace\__loadF64($l10 + 24);
$l28 = $t53 + $t54;
if ((($l25 > $l28))) { goto B163; }
if ((($l28 != $l28))) { goto B163; }
$l24 = $l28;
if ((($l25 != $l28))) { goto B162; }
$l24 = \unpack('e', \pack('q', ((\unpack('q', \pack('e', $l28))[1]) & (\unpack('q', \pack('e', $l25))[1]))))[1];
goto B162;
B165:
if (((((int)((($l25 - $l22) <= $l6))) === 0))) { goto B50; }
$l10 = 1;
if (((((int)(($l5 > (($l16 + ($l17 + ($l23 - $l22))) + (0.02))))) === 0))) { goto B26; }
goto B50;
B164:
namespace\f48(35298229, 187);
namespace\__trap();
B163:
$l24 = $l25;
B162:
$t60 = namespace\__loadF64((((($l14 + ((($l11 * 96) & 0xFFFFFFFF))) & 0xFFFFFFFF) + 16) & 0xFFFFFFFF));
$l25 = $l28 + $t60;
if ((($l23 > $l25))) { continue 1; }
if ((($l25 != $l25))) { continue 1; }
$l23 = (($l23 == $l25)) ? (\unpack('e', \pack('q', ((\unpack('q', \pack('e', $l25))[1]) & (\unpack('q', \pack('e', $l23))[1]))))[1]) : $l25;
continue 1;
}
B78:
namespace\f48(35298229, 68);
namespace\__trap();
B51:
namespace\f48(35298229, 28);
namespace\__trap();
B50:
if (((($l18 & 1) === 0))) { goto B48; }
B49:
$l26 = ($l4 + 1) & 0xFFFFFFFF;
$l5 = $l15 + (0.02);
$l21 = (namespace\__loadI64((($l0 + 40) & 0xFFFFFFFF)));
$l8 = 0;
while (true) {
if ((++$__bloodpdfEngineTicks & 8191) === 0) namespace\__deadline();
if ((($l21 === 0))) { goto B27; }
$l11 = ((namespace\__loadI32($l0 + 32)) + $l8) & 0xFFFFFFFF;
$l16 = (namespace\__loadF64((($l11 + 8) & 0xFFFFFFFF)));
$l17 = (namespace\__loadF64($l0 + 8));
if (((F791::run((namespace\__loadI32((($l11 + 84) & 0xFFFFFFFF))), $l2)) & 1)) { goto B246; }
$l16 = $l16 - $l17;
if (((((int)(($l15 > $l6))) ^ 4294967295) & (((int)(($l16 <= $l5))) ^ 1))) { goto B246; }
$l10 = 1;
if (((F577::run($l11, $l1 - $l16, $l2, $l3, $l26)) & 1)) { goto B26; }
B246:
$l21 = (\is_int($v64 = $l21 + -1) ? $v64 : namespace\__add64($l21, -1));
$l8 = ($l8 + 104) & 0xFFFFFFFF;
continue 1;
}
B48:
$l21 = 0;
$l10 = 84;
while (true) {
if ((++$__bloodpdfEngineTicks & 8191) === 0) namespace\__deadline();
$l20 = (namespace\__loadI64($l8));
$l11 = (int)(!(($l21 ^ \PHP_INT_MIN) < ($l20 ^ \PHP_INT_MIN)));
if (($l11)) { goto B266; }
if (((((F791::run((namespace\__loadI32((((namespace\__loadI32($l0 + 32)) + $l10) & 0xFFFFFFFF))), $l2)) & 1) === 0))) { goto B266; }
$l10 = ($l10 + 104) & 0xFFFFFFFF;
$l21 = (\is_int($v64 = $l21 + 1) ? $v64 : namespace\__add64($l21, 1));
continue 1;
}
B266:
if ((($l21 === $l20))) { goto B27; }
if ((($l19 === 0))) { goto B288; }
if ((!(($l21 ^ \PHP_INT_MIN) < ($l20 ^ \PHP_INT_MIN)))) { goto B292; }
$l10 = (namespace\__loadI32($l0 + 32));
$l8 = ($l21 & 0xFFFFFFFF);
$l11 = (namespace\__loadI32((((($l10 + ((($l8 * 104) & 0xFFFFFFFF))) & 0xFFFFFFFF) + 88) & 0xFFFFFFFF)));
if (((($l11 ^ \PHP_INT_MIN) < ($l13 ^ \PHP_INT_MIN)))) { goto B291; }
namespace\f48(35298229, 321);
namespace\__trap();
B292:
namespace\f48(35298229, 327);
namespace\__trap();
B291:
if (((((int)(($l15 <= $l6))) === 0))) { goto B286; }
$t88 = namespace\__loadF64((($l14 + ((($l11 * 96) & 0xFFFFFFFF))) & 0xFFFFFFFF));
$l15 = ($l15 + $t88) + (0.02);
goto B287;
B288:
if (((((int)(($l15 <= $l6))) === 0))) { goto B286; }
if (($l11)) { goto B30; }
$l8 = ($l21 & 0xFFFFFFFF);
$l10 = (namespace\__loadI32($l0 + 32));
$l15 = 0.02;
B287:
$t92 = namespace\__loadF64((((($l10 + ((($l8 * 104) & 0xFFFFFFFF))) & 0xFFFFFFFF) + 8) & 0xFFFFFFFF));
$t93 = namespace\__loadF64($l0 + 8);
if (((($t92 - $t93) > $l15))) { goto B27; }
B286:
if (((((F572::run($l0)) & 1) === 0))) { goto B329; }
$l10 = (namespace\__loadI32($l12 + 2996));
$l21 = ((($l10 > 1)) ? $l10 : 1);
$l21 = ((($l20 ^ \PHP_INT_MIN) < ($l21 ^ \PHP_INT_MIN))) ? $l20 : $l21;
$l20 = (\is_int($v64 = $l21 + -1) ? $v64 : namespace\__add64($l21, -1));
if ((!(($l21 ^ \PHP_INT_MIN) < ($l20 ^ \PHP_INT_MIN)))) { goto B328; }
namespace\f45(35298229, 364);
namespace\__trap();
B329:
if ((!(($l21 ^ \PHP_INT_MIN) < ($l20 ^ \PHP_INT_MIN)))) { goto B29; }
$l8 = ((namespace\__loadI32($l0 + 32)) + (namespace\__mul32((($l21 & 0xFFFFFFFF)), 104))) & 0xFFFFFFFF;
$l11 = (namespace\__loadI32($l8 + 84));
if ((!(($l11 ^ \PHP_INT_MIN) < ($l7 ^ \PHP_INT_MIN)))) { goto B28; }
$l10 = 0;
if (((namespace\__loadI328U((((($l9 + ((($l11 * 3128) & 0xFFFFFFFF))) & 0xFFFFFFFF) + 3087) & 0xFFFFFFFF))))) { goto B26; }
$l4 = ($l4 + 1) & 0xFFFFFFFF;
$t105 = namespace\__loadF64($l8 + 8);
$t106 = namespace\__loadF64($l0 + 8);
$l1 = $l1 - ($t105 - $t106);
$l0 = $l8;
continue 1;
B328:
break;
}
$l10 = ((namespace\__loadI32($l0 + 32)) + (namespace\__mul32((($l20 & 0xFFFFFFFF)), 104))) & 0xFFFFFFFF;
$t108 = namespace\__loadF64($l10 + 8);
$t109 = namespace\__loadF64($l10 + 24);
$t110 = namespace\__loadF64($l0 + 8);
$s0 = (int)(((($t108 + $t109) - $t110) > $l6));
return $s0;
B30:
namespace\f48(35298229, 342);
namespace\__trap();
B29:
namespace\f48(35298229, 393);
namespace\__trap();
B28:
namespace\f48(35298229, 399);
namespace\__trap();
B27:
$l10 = 0;
B26:
return $l10;
}
}
