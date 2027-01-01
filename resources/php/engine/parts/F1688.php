<?php
namespace JoDeveloper\LaravelPdf\Generated\Engine;
final class F1688 {
public static function run($l0, $l1, $l2, $l3) {
$l5 = 0.0;
$l6 = 0.0;
$l7 = 0.0;
$l4 = (namespace\__loadI32($l0 + 88));
if ((!(($l4 ^ \PHP_INT_MIN) < ($l3 ^ \PHP_INT_MIN)))) { goto B5; }
$l2 = ($l2 + ((($l4 * 96) & 0xFFFFFFFF))) & 0xFFFFFFFF;
$t2 = namespace\__loadF64($l2 + 32);
$t3 = namespace\__loadF64($l2 + 64);
$l5 = $t2 + $t3;
if ((((namespace\__loadI64((($l0 + 40) & 0xFFFFFFFF))) === 0))) { goto B14; }
$l6 = (namespace\__loadF64($l0 + 24));
$t8 = namespace\__loadF64((namespace\__loadI32($l0 + 32)) + 24);
$l5 = $l5 + $t8;
if ((($l6 < $l5))) { goto B4; }
if ((($l5 != $l5))) { goto B4; }
if ((($l6 == $l5))) { goto B27; }
$s0 = $l5;
return $s0;
B27:
$l6 = \unpack('e', \pack('q', ((\unpack('q', \pack('e', $l5))[1]) | (\unpack('q', \pack('e', $l6))[1]))))[1];
goto B4;
B14:
if ((((namespace\__loadI3216U($l0 + 100)) === 0))) { goto B36; }
if ((((namespace\__loadI328U($l1 + 3051)) !== 1))) { goto B41; }
$l7 = (namespace\__loadF64($l1 + 2808)) * (1.2);
goto B40;
B41:
$l7 = (namespace\__loadF64($l1 + 2816));
if ((((namespace\__loadI328U($l1 + 3050)) !== 1))) { goto B40; }
$t20 = namespace\__loadF64($l1 + 2808);
$l7 = $l7 * $t20;
B40:
$l6 = (namespace\__loadF64($l0 + 24));
$l5 = $l5 + $l7;
if ((($l6 < $l5))) { goto B4; }
if ((($l5 != $l5))) { goto B4; }
if ((($l6 == $l5))) { goto B64; }
$s0 = $l5;
return $s0;
B64:
$s0 = \unpack('e', \pack('q', ((\unpack('q', \pack('e', $l5))[1]) | (\unpack('q', \pack('e', $l6))[1]))))[1];
return $s0;
B36:
$l6 = (namespace\__loadF64($l0 + 24));
if ((($l6 < $l5))) { goto B4; }
if ((($l5 != $l5))) { goto B4; }
if ((($l6 == $l5))) { goto B79; }
$s0 = $l5;
return $s0;
B79:
$s0 = \unpack('e', \pack('q', ((\unpack('q', \pack('e', $l5))[1]) | (\unpack('q', \pack('e', $l6))[1]))))[1];
return $s0;
B5:
namespace\f48(617443578, 1);
namespace\__trap();
B4:
return $l6;
}
}
