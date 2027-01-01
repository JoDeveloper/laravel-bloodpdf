<?php
namespace JoDeveloper\LaravelPdf\Generated\Engine;
final class F641 {
public static function run($l0, $l1) {
if (((((int)(($l0 >= (0.0)))) === 0))) { goto B4; }
if ((($l1 >= (0.0)))) { goto B3; }
B4:
if (((((int)(($l0 <= (0.0)))) === 0))) { goto B10; }
if ((($l1 <= (0.0)))) { goto B2; }
B10:
$s0 = $l0 + $l1;
return $s0;
B3:
if ((($l0 > $l1))) { goto B1; }
if ((($l0 != $l1))) { goto B0; }
$s0 = \unpack('e', \pack('q', ((\unpack('q', \pack('e', $l1))[1]) & (\unpack('q', \pack('e', $l0))[1]))))[1];
return $s0;
B2:
if ((($l0 < $l1))) { goto B1; }
if ((($l0 != $l1))) { goto B0; }
$l0 = \unpack('e', \pack('q', ((\unpack('q', \pack('e', $l1))[1]) | (\unpack('q', \pack('e', $l0))[1]))))[1];
B1:
$s0 = $l0;
return $s0;
B0:
return $l1;
}
}
