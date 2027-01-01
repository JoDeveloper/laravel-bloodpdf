<?php
namespace JoDeveloper\LaravelPdf\Generated\Engine;
final class F1753 {
public static function run($l0, $l1, $l2, $l3, $l4, $l5, $l6, $l7, $l8, $l9, $l10, $l11, $l12, $l13) {
$l16 = 0.0;
$l17 = 0.0;
$l14 = 1;
$l15 = (namespace\__loadI64($l2 + 16));
$t1 = namespace\__loadI64($l2 + 8);
if (((((($l15 < -6917529027641081856)) ? (((($l15 >> 56) & 255)) & 31) : $t1) !== 0))) { goto B6; }
$l16 = 0.0;
$l11 = $l1;
goto B5;
B6:
$l14 = 0;
$l2 = (namespace\f63(1228192, $l2));
if (((($l2 >= 0x80000000 ? $l2 - 0x100000000 : $l2) < namespace\__s32(0)))) { goto B4; }
$l14 = 0;
if ((($l2 !== 17))) { goto B22; }
$l11 = 0.0;
$l16 = $l1;
goto B5;
B22:
$l16 = 0.0;
$l17 = (($l11 > (0.0))) ? $l11 : $l6;
$l10 = (($l10 > (0.0))) ? $l10 : $l5;
$l11 = 1.0;
$t6 = $l2;
if ($t6 === 0) { goto B33; } elseif ($t6 === 1) { goto B51; } elseif ($t6 === 2) { goto B50; } elseif ($t6 === 3) { goto B49; } elseif ($t6 === 4) { goto B48; } elseif ($t6 === 5) { goto B47; } elseif ($t6 === 6) { goto B46; } elseif ($t6 === 7) { goto B45; } elseif ($t6 === 8) { goto B44; } elseif ($t6 === 9) { goto B43; } elseif ($t6 === 10) { goto B42; } elseif ($t6 === 11) { goto B41; } elseif ($t6 === 12) { goto B40; } elseif ($t6 === 13) { goto B57; } elseif ($t6 === 14) { goto B56; } elseif ($t6 === 15) { goto B55; } elseif ($t6 === 16) { goto B54; } elseif ($t6 === 17) { goto B34; } elseif ($t6 === 18) { goto B53; } elseif ($t6 === 19) { goto B52; } elseif ($t6 === 20) { goto B53; } elseif ($t6 === 21) { goto B52; } elseif ($t6 === 22) { goto B39; } elseif ($t6 === 23) { goto B38; } elseif ($t6 === 24) { goto B57; } elseif ($t6 === 25) { goto B56; } elseif ($t6 === 26) { goto B57; } elseif ($t6 === 27) { goto B56; } elseif ($t6 === 28) { goto B55; } elseif ($t6 === 29) { goto B54; } elseif ($t6 === 30) { goto B57; } elseif ($t6 === 31) { goto B56; } elseif ($t6 === 32) { goto B57; } elseif ($t6 === 33) { goto B56; } elseif ($t6 === 34) { goto B55; } elseif ($t6 === 35) { goto B54; } elseif ($t6 === 36) { goto B57; } elseif ($t6 === 37) { goto B56; } elseif ($t6 === 38) { goto B57; } elseif ($t6 === 39) { goto B56; } elseif ($t6 === 40) { goto B55; } elseif ($t6 === 41) { goto B54; } elseif ($t6 === 42) { goto B57; } elseif ($t6 === 43) { goto B56; } elseif ($t6 === 44) { goto B37; } elseif ($t6 === 45) { goto B36; } elseif ($t6 === 46) { goto B45; } elseif ($t6 === 47) { goto B44; } elseif ($t6 === 48) { goto B35; } else { goto B34; }
B57:
$l11 = namespace\__fdiv($l5, (100.0));
goto B33;
B56:
$l11 = namespace\__fdiv($l6, (100.0));
goto B33;
B55:
if ((($l5 < $l6))) { goto B67; }
if ((($l6 != $l6))) { goto B67; }
if ((($l5 == $l6))) { goto B72; }
$l5 = $l6;
goto B67;
B72:
$l5 = \unpack('e', \pack('q', ((\unpack('q', \pack('e', $l6))[1]) | (\unpack('q', \pack('e', $l5))[1]))))[1];
B67:
$l11 = namespace\__fdiv($l5, (100.0));
goto B33;
B54:
if ((($l5 > $l6))) { goto B83; }
if ((($l6 != $l6))) { goto B83; }
if ((($l5 == $l6))) { goto B88; }
$l5 = $l6;
goto B83;
B88:
$l5 = \unpack('e', \pack('q', ((\unpack('q', \pack('e', $l6))[1]) & (\unpack('q', \pack('e', $l5))[1]))))[1];
B83:
$l11 = namespace\__fdiv($l5, (100.0));
goto B33;
B53:
$l11 = namespace\__fdiv($l10, (100.0));
goto B33;
B52:
$l11 = namespace\__fdiv($l17, (100.0));
goto B33;
B51:
$l11 = 0.75;
goto B33;
B50:
$l11 = 72.0;
goto B33;
B49:
$l11 = 28.346456692913385;
goto B33;
B48:
$l11 = 2.8346456692913384;
goto B33;
B47:
$l11 = 12.0;
goto B33;
B46:
$l11 = 0.7086614173228346;
goto B33;
B45:
$l11 = $l3;
goto B33;
B44:
$l11 = $l4;
goto B33;
B43:
$l11 = (($l12 > (0.0))) ? $l12 : ($l3 * (0.5));
goto B33;
B42:
$l11 = $l7;
goto B33;
B41:
$l11 = $l8;
goto B33;
B40:
$l11 = $l9;
goto B33;
B39:
if ((($l10 < $l17))) { goto B141; }
if ((($l17 != $l17))) { goto B141; }
if ((($l10 == $l17))) { goto B146; }
$l10 = $l17;
goto B141;
B146:
$l10 = \unpack('e', \pack('q', ((\unpack('q', \pack('e', $l17))[1]) | (\unpack('q', \pack('e', $l10))[1]))))[1];
B141:
$l11 = namespace\__fdiv($l10, (100.0));
goto B33;
B38:
if ((($l10 > $l17))) { goto B157; }
if ((($l17 != $l17))) { goto B157; }
if ((($l10 == $l17))) { goto B162; }
$l10 = $l17;
goto B157;
B162:
$l10 = \unpack('e', \pack('q', ((\unpack('q', \pack('e', $l17))[1]) & (\unpack('q', \pack('e', $l10))[1]))))[1];
B157:
$l11 = namespace\__fdiv($l10, (100.0));
goto B33;
B37:
$l11 = (($l13 > (0.0))) ? $l13 : ($l3 * (0.7));
goto B33;
B36:
$l11 = $l4 * (0.7);
goto B33;
B35:
$l11 = $l4 * (0.5);
goto B33;
B34:
$l11 = $l4 * (0.5);
B33:
$l11 = $l1 * $l11;
B5:
namespace\__storeI328($l0 + 24, $l14);
namespace\__storeF64($l0 + 16, $l16);
namespace\__storeF64($l0 + 8, $l11);
$l14 = 1;
B4:
namespace\__storeI328($l0, $l14);
}
}
