<?php
namespace JoDeveloper\LaravelPdf\Generated\Engine;
final class F1916 {
public static function run($l0, $l1, $l2) {
global $__bloodpdfEngineTicks;
$l3 = 0;
$l4 = 0.0;
$l5 = 0.0;
$l6 = 0;
$l7 = 0;
$l8 = 0.0;
$l9 = 0.0;
$l10 = 0.0;
$l11 = 0.0;
$l12 = 0.0;
$l13 = 0.0;
$l14 = 0.0;
$l15 = 0.0;
$l16 = 0.0;
$l17 = 0.0;
if ((($l2 === 0))) { goto B18; }
$l3 = ($l1 + 4294967240) & 0xFFFFFFFF;
$l4 = 1.0E+18;
$l5 = -1.0E+18;
$l6 = 0;
$l7 = 0;
$l8 = -1.0E+18;
$l9 = 1.0E+18;
goto B17;
B18:
namespace\__zero24($l0 + 8);
namespace\__storeI64($l0, 0);
return;
B17:
while (true) {
if ((++$__bloodpdfEngineTicks & 8191) === 0) namespace\__deadline();
$l10 = $l5;
while (true) {
if ((++$__bloodpdfEngineTicks & 8191) === 0) namespace\__deadline();
$l1 = ($l3 + (namespace\__mul32((($l7 & 0xFFFFFFFF)), 56))) & 0xFFFFFFFF;
while (true) {
if ((++$__bloodpdfEngineTicks & 8191) === 0) namespace\__deadline();
if ((($l2 === $l7))) { goto B39; }
$l7 = (\is_int($v64 = $l7 + 1) ? $v64 : namespace\__add64($l7, 1));
$l1 = ($l1 + 56) & 0xFFFFFFFF;
$t3 = (namespace\__loadI328U($l1));
if ($t3 === 0) { goto B49; } elseif ($t3 === 1) { goto B49; } elseif ($t3 === 2) { goto B43; } elseif ($t3 === 3) { continue 1; } else { goto B49; }
B49:
break;
}
$l11 = (namespace\__loadF64($l1 + 16));
$l5 = (($l11 > $l10)) ? $l11 : $l10;
$l12 = (namespace\__loadF64($l1 + 8));
$l8 = (($l12 > $l8)) ? $l12 : $l8;
$l4 = (($l11 < $l4)) ? $l11 : $l4;
$l9 = (($l12 < $l9)) ? $l12 : $l9;
$l6 = 1;
continue 2;
B43:
$l11 = (namespace\__loadF64($l1 + 24));
$l5 = $l11;
$l13 = (namespace\__loadF64($l1 + 40));
if ((($l11 < $l13))) { goto B71; }
$l5 = $l11;
if ((($l13 != $l13))) { goto B71; }
$l5 = $l13;
if ((($l11 != $l13))) { goto B71; }
$l5 = \unpack('e', \pack('q', ((\unpack('q', \pack('e', $l13))[1]) | (\unpack('q', \pack('e', $l11))[1]))))[1];
B71:
$l12 = (namespace\__loadF64($l1 + 8));
$l14 = $l12;
if ((($l12 < $l5))) { goto B87; }
$l14 = $l12;
if ((($l5 != $l5))) { goto B87; }
if ((($l12 == $l5))) { goto B93; }
$l14 = $l5;
goto B87;
B93:
$l14 = \unpack('e', \pack('q', ((\unpack('q', \pack('e', $l5))[1]) | (\unpack('q', \pack('e', $l12))[1]))))[1];
B87:
if ((($l9 < $l14))) { goto B101; }
if ((($l14 != $l14))) { goto B101; }
if ((($l9 == $l14))) { goto B106; }
$l9 = $l14;
goto B101;
B106:
$l9 = \unpack('e', \pack('q', ((\unpack('q', \pack('e', $l14))[1]) | (\unpack('q', \pack('e', $l9))[1]))))[1];
B101:
$l14 = (namespace\__loadF64($l1 + 32));
$l15 = $l14;
$l16 = (namespace\__loadF64($l1 + 48));
if ((($l14 < $l16))) { goto B117; }
$l15 = $l14;
if ((($l16 != $l16))) { goto B117; }
$l15 = $l16;
if ((($l14 != $l16))) { goto B117; }
$l15 = \unpack('e', \pack('q', ((\unpack('q', \pack('e', $l16))[1]) | (\unpack('q', \pack('e', $l14))[1]))))[1];
B117:
$l5 = (namespace\__loadF64($l1 + 16));
$l17 = $l5;
if ((($l5 < $l15))) { goto B133; }
$l17 = $l5;
if ((($l15 != $l15))) { goto B133; }
if ((($l5 == $l15))) { goto B139; }
$l17 = $l15;
goto B133;
B139:
$l17 = \unpack('e', \pack('q', ((\unpack('q', \pack('e', $l15))[1]) | (\unpack('q', \pack('e', $l5))[1]))))[1];
B133:
if ((($l4 < $l17))) { goto B147; }
if ((($l17 != $l17))) { goto B147; }
if ((($l4 == $l17))) { goto B152; }
$l4 = $l17;
goto B147;
B152:
$l4 = \unpack('e', \pack('q', ((\unpack('q', \pack('e', $l17))[1]) | (\unpack('q', \pack('e', $l4))[1]))))[1];
B147:
if ((($l11 > $l13))) { goto B160; }
if ((($l13 != $l13))) { goto B160; }
if ((($l11 == $l13))) { goto B165; }
$l11 = $l13;
goto B160;
B165:
$l11 = \unpack('e', \pack('q', ((\unpack('q', \pack('e', $l13))[1]) & (\unpack('q', \pack('e', $l11))[1]))))[1];
B160:
if ((($l12 > $l11))) { goto B173; }
if ((($l11 != $l11))) { goto B173; }
if ((($l12 == $l11))) { goto B178; }
$l12 = $l11;
goto B173;
B178:
$l12 = \unpack('e', \pack('q', ((\unpack('q', \pack('e', $l11))[1]) & (\unpack('q', \pack('e', $l12))[1]))))[1];
B173:
if ((($l8 > $l12))) { goto B186; }
if ((($l12 != $l12))) { goto B186; }
if ((($l8 == $l12))) { goto B191; }
$l8 = $l12;
goto B186;
B191:
$l8 = \unpack('e', \pack('q', ((\unpack('q', \pack('e', $l12))[1]) & (\unpack('q', \pack('e', $l8))[1]))))[1];
B186:
if ((($l14 > $l16))) { goto B199; }
if ((($l16 != $l16))) { goto B199; }
if ((($l14 == $l16))) { goto B204; }
$l14 = $l16;
goto B199;
B204:
$l14 = \unpack('e', \pack('q', ((\unpack('q', \pack('e', $l16))[1]) & (\unpack('q', \pack('e', $l14))[1]))))[1];
B199:
if ((($l5 > $l14))) { goto B212; }
if ((($l14 != $l14))) { goto B212; }
if ((($l5 == $l14))) { goto B217; }
$l5 = $l14;
goto B212;
B217:
$l5 = \unpack('e', \pack('q', ((\unpack('q', \pack('e', $l14))[1]) & (\unpack('q', \pack('e', $l5))[1]))))[1];
B212:
$l6 = 1;
if ((($l10 > $l5))) { continue 1; }
if ((($l5 != $l5))) { continue 1; }
break;
}
$l6 = 1;
if ((($l10 != $l5))) { continue 1; }
$l5 = \unpack('e', \pack('q', ((\unpack('q', \pack('e', $l5))[1]) & (\unpack('q', \pack('e', $l10))[1]))))[1];
continue 1;
B39:
break;
}
if (($l6 & 1)) { goto B240; }
namespace\__zero24($l0 + 8);
namespace\__storeI64($l0, 0);
return;
B240:
namespace\__storeF64($l0 + 8, $l4);
namespace\__storeF64($l0, $l9);
namespace\__storeF64($l0 + 24, $l10 - $l4);
namespace\__storeF64($l0 + 16, $l8 - $l9);
}
}
