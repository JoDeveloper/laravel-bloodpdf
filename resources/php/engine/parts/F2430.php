<?php
namespace JoDeveloper\LaravelPdf\Generated\Engine;
final class F2430 {
public static function run($l0, $l1) {
$l3 = 0.0;
$l2 = (namespace\__loadF64($l0 + 168));
if ((($l2 > $l1))) { goto B3; }
if ((($l1 != $l1))) { goto B3; }
$l3 = $l1;
if ((($l2 != $l1))) { goto B2; }
$l3 = \unpack('e', \pack('q', ((\unpack('q', \pack('e', $l1))[1]) & (\unpack('q', \pack('e', $l2))[1]))))[1];
goto B2;
B3:
$l3 = $l2;
B2:
namespace\__storeF64($l0 + 168, $l3);
$l2 = (namespace\__loadF64($l0 + 176));
if ((($l2 < $l1))) { goto B19; }
if ((($l1 != $l1))) { goto B19; }
if ((($l2 == $l1))) { goto B26; }
$l2 = $l1;
goto B19;
B26:
$l2 = \unpack('e', \pack('q', ((\unpack('q', \pack('e', $l1))[1]) | (\unpack('q', \pack('e', $l2))[1]))))[1];
B19:
namespace\__storeF64($l0 + 176, $l2);
}
}
