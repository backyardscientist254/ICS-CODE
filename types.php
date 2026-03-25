<?php
echo '<h3>Part A — Loose equality (==)</h3>';
echo '<pre>';
var_dump(0 == 'abc');
var_dump(0 == false);
var_dump(1 == true);
var_dump('' == false);
var_dump(null == false);
var_dump('1' == true);
echo '</pre>';

echo '<h3>Part B — Strict equality (===)</h3>';
echo '<pre>';
var_dump(0 === 'abc');
var_dump(1 === true);
var_dump('1' === '1');
echo '</pre>';

echo '<h3>Part C — Explicit casting</h3>';
echo '<pre>';
var_dump((int) '3.9');
var_dump((float) '3.14abc');
var_dump((bool) '');
var_dump((bool) '0');
var_dump((bool) 'false');
var_dump((string) true);
var_dump((string) false);
var_dump((string) null);
echo '</pre>';
