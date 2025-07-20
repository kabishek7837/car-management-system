function Calculate(){

    var oneStar = +document.getElementById('one').value;
    var twoStar = +document.getElementById('two').value;
    var threeStar = +document.getElementById('three').value;
    var fourStar = +document.getElementById('four').value;
    var fiveStar = +document.getElementById('five').value;
  
    var oneTotal = oneStar * 1;
    var twoTotal = twoStar * 2;
    var threeTotal = threeStar *3
    var fourTotal = fourStar * 4;
    var fiveTotal = fiveStar * 5;
  
    var totalClicks = (oneStar + twoStar + threeStar + fourStar + fiveStar);
    var totalStars = (oneTotal + twoTotal + threeTotal + fourTotal + fiveTotal);
    var avgStars = (totalStars/totalClicks);
    
    avgStars = avgStars.toPrecision(3);
    
    if(avgStars.toString().split(".")[1]==0)
      avgStars = Number(avgStars).toPrecision(1);
  
    var stars = '&#9733;';
    document.getElementById('resultTitle').style.display = 'block';
    document.getElementById('roundp').style.display = 'block';
    document.getElementById('avg').innerHTML = avgStars;
    
    for(var i = 0 ;i<(Math.round(avgStars))-1;i++)
    {
      stars=stars+' &#9733;';
    }
    document.getElementById('round').innerHTML = stars;
  }
  