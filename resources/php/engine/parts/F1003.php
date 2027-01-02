<?php
namespace JoDeveloper\LaravelPdf\Generated\Engine;
final class F1003 {
public static function run($l0, $l1, $l2, $l3, $l4, $l5, $l6) {
global $__bloodpdfEngineTicks;
$l10 = 0;
$l11 = 0;
$l7 = $l5 + (0.001);
$l8 = $l6 + (-0.001);
$l4 = $l3 + $l4;
$l9 = 0;
while (true) {
if ((++$__bloodpdfEngineTicks & 8191) === 0) namespace\__deadline();
$l10 = ($l1 + (namespace\__mul32((($l9 & 0xFFFFFFFF)), 40))) & 0xFFFFFFFF;
while (true) {
if ((++$__bloodpdfEngineTicks & 8191) === 0) namespace\__deadline();
if ((($l2 === $l9))) { goto B11; }
$l5 = (namespace\__loadF64((($l10 + 16) & 0xFFFFFFFF)));
if (((((int)(($l5 > (0.0)))) === 0))) { goto B18; }
$l6 = (namespace\__loadF64((($l10 + 8) & 0xFFFFFFFF)));
if (((((int)(($l6 < $l8))) === 0))) { goto B18; }
$t5 = namespace\__loadF64((($l10 + 24) & 0xFFFFFFFF));
if (((((int)((($l6 + $t5) > $l7))) === 0))) { goto B18; }
$l11 = (\is_int($v64 = $l9 + 1) ? $v64 : namespace\__add64($l9, 1));
$t8 = ((namespace\__loadI328U((($l10 + 32) & 0xFFFFFFFF))) + 4294967295) & 0xFFFFFFFF;
if ($t8 === 0) { goto B17; } elseif ($t8 === 1) { goto B12; } else { goto B18; }
B18:
$l9 = (\is_int($v64 = $l9 + 1) ? $v64 : namespace\__add64($l9, 1));
$l10 = ($l10 + 40) & 0xFFFFFFFF;
continue 1;
B17:
break;
}
$l9 = $l11;
$t9 = namespace\__loadF64($l10);
$l5 = $l5 + $t9;
if ((($l3 > $l5))) { continue 1; }
$l9 = $l11;
if ((($l5 != $l5))) { continue 1; }
$l3 = (($l3 == $l5)) ? (\unpack('e', \pack('q', ((\unpack('q', \pack('e', $l5))[1]) & (\unpack('q', \pack('e', $l3))[1]))))[1]) : $l5;
$l9 = $l11;
continue 1;
B12:
$l9 = $l11;
$l5 = (namespace\__loadF64($l10));
if ((($l4 < $l5))) { continue 1; }
$l9 = $l11;
if ((($l5 != $l5))) { continue 1; }
$l4 = (($l4 == $l5)) ? (\unpack('e', \pack('q', ((\unpack('q', \pack('e', $l5))[1]) | (\unpack('q', \pack('e', $l4))[1]))))[1]) : $l5;
$l9 = $l11;
continue 1;
B11:
break;
}
$l5 = $l3;
if ((($l3 > $l4))) { goto B68; }
$l5 = $l3;
if ((($l4 != $l4))) { goto B68; }
if ((($l3 == $l4))) { goto B74; }
$l5 = $l4;
goto B68;
B74:
$l5 = \unpack('e', \pack('q', ((\unpack('q', \pack('e', $l4))[1]) & (\unpack('q', \pack('e', $l3))[1]))))[1];
B68:
namespace\__storeF64($l0 + 8, $l5);
namespace\__storeF64($l0, $l3);
}
}
