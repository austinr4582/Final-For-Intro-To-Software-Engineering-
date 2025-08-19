/**
   *
   * Dice Roller
   *
   * Assignment: TBD
   * Author: Jocelyn Richardt 
   * Date: 11/12/2024
   *
   */

var CANVAS_HEIGHT = 400;
var CANVAS_WIDTH = 400;

/**
 * Processing JS setup function
 * 
 * Overload the processing js setup to set the canvas size.
 */
void setup() {
    size(CANVAS_WIDTH, CANVAS_HEIGHT);
}

var DiceRoller = function () {
    this.selectMessage = "Click on Die to keep or unkeep."
    this.rerollMessage = "Click anywhere else to reroll"
    this.animationRollingCount = 20;

    this.NBR_DICE = 5;


    //initialize the array of dice
    this.dice = [];
    var yPos = 40;
    for (var i = 0; i < this.NBR_DICE; i++) {
        this.dice.push(new Die(60, yPos));
        yPos += 60;
    }
}

/*
 *  draw - draws dice roller on the canvas
 */
DiceRoller.prototype.draw = function () {

    if (this.animationRollingCount > 0) {
        background(0, 0, 0);
        for (var i = 0; i < this.dice.length; i++) {

            this.dice[i].roll();
            this.dice[i].draw();
        }
        this.animationRollingCount--;

        textSize(20);
        text(this.selectMessage, 10, 350);
        text(this.rerollMessage, 10, 380);
    }

}
/*
 * stop rolling all dice
 */
DiceRoller.prototype.stopRolling = function () {
    for (var i = 0; i < this.dice.length; i++) {
        this.dice[i].stopRolling();
    }
    this.selectMessage = "Click on Die to mark complete."
    this.rerollMessage = "There are no more rolls left"
    this.animationRollingCount = 1;
    this.draw();

}

/*
 * stop rolling all dice
 */
DiceRoller.prototype.roll = function () {

    this.currentRollCount--;
    if (this.currentRollCount >= 0) {
        this.animationRollingCount = 20;
    } else {
        this.stopRolling();
    }
}
/*
 *  reset rolling all dice
 */
DiceRoller.prototype.resetRolling = function () {
    for (var i = 0; i < this.dice.length; i++) {
        this.dice[i].reset();
    }
    this.currentRollCount = 3;
    this.selectMessage = "Click on Die to keep or unkeep."
    this.rerollMessage = "Click anywhere else to reroll"
    this.animationRollingCount = 1;
    this.draw();

}
/*
 *   Die object - a six-sided die
 *
 *  Parameters
 *    x  - center x of the missile
 *    y  - center y of the missile
 */
var Die = function (x, y) {

    this.size = 50;
    this.centerX = x;
    this.centerY = y;
    this.faceValue = 6;
    this.checked = false;
    this.keep = false;
    this.rollMode = true;

    this.standardDieColor = color(255, 0, 0); //red
    this.standardDotColor = color(255, 255, 255);   //white
    this.checkedDieColor = color(255, 255, 255);  //white
    this.checkedDotColor = color(255, 0, 0);  //red

    this.keepColor = color(255, 255, 255);
    this.dieColor = this.standardDieColor;
    this.dotColor = this.standardDotColor;

    this.dotSizeFactor = 5;
    this.dotSize = this.size / this.dotSizeFactor;
    this.speed = 1;  //speed of the missile
    this.exercise = ["1 Week of logging food",
        "2 sets of 10 pushups",
        "3 sets of 10 situps",
        "4 sets of 10 lunges",
        "5 sets of 10 bicep curls",
        "6 sets of 10 squats",
    ];

};

Die.prototype.showExercise = function () {
    // fill(255, 0, 0);
    // rect(this.centerX-this.size,this.centerY-this.size, this.size*2, this.size*2);

    if (this.checked) {
        fill(255, 255, 255);
        stroke(255, 255, 255);
        line(this.centerX + this.size, this.centerY, this.centerX + this.size + 200, this.centerY);
    } else {
        fill(0, 0, 0);
        stroke(0, 0, 0);

        line(this.centerX + this.size, this.centerY, this.centerX + this.size + 200, this.centerY);
    }
    stroke(255, 255, 255);  //white text
    fill(255, 255, 255);  //white text
    textSize(20);
    text(this.exercise[this.faceValue - 1], this.centerX + this.size, this.centerY + 10);

};

Die.prototype.isClicked = function () {

    if ((mouseX > (this.centerX - this.size / 2)) && (mouseX < (this.centerX + this.size / 2)) &&
        (mouseY > (this.centerY - this.size / 2)) && (mouseY < (this.centerY + this.size / 2))) {
        if (this.rollMode) {
            this.keep = !this.keep;
        } else {
            this.checked = !this.checked;
        }
        this.draw();
        return true;
    }
    return false;
};

/*
 *  draw - draws missile at current location
 */
Die.prototype.draw = function () {

    if (this.checked) {
        this.dieColor = this.checkedDieColor;
        this.dotColor = this.checkedDotColor;
    } else {
        this.dieColor = this.standardDieColor;
        this.dotColor = this.standardDotColor;
    }
    fill(this.dieColor);

    if (this.keep) {
        stroke(this.keepColor);
    } else {
        stroke(this.dieColor);
    }

    strokeWeight(3);
    rect(this.centerX - this.size / 2, this.centerY - this.size / 2, this.size, this.size);

    stroke(this.dotColor);
    fill(this.dotColor);
    switch (this.faceValue) {
        case 1:
            ellipse(this.centerX, this.centerY, this.dotSize, this.dotSize);
            break;
        case 2:
            ellipse(this.centerX + this.size / 4, this.centerY + this.size / 4,
                this.dotSize, this.dotSize);
            ellipse(this.centerX - this.size / 4, this.centerY - this.size / 4,
                this.dotSize, this.dotSize);
            break;
        case 3:
            ellipse(this.centerX, this.centerY + this.size / 3,
                this.dotSize, this.dotSize);
            ellipse(this.centerX, this.centerY - this.size / 3,
                this.dotSize, this.dotSize);
            ellipse(this.centerX, this.centerY,
                this.dotSize, this.dotSize);

            break;
        case 4:
            ellipse(this.centerX - this.size / 3, this.centerY + this.size / 3,
                this.dotSize, this.dotSize);
            ellipse(this.centerX - this.size / 3, this.centerY - this.size / 3,
                this.dotSize, this.dotSize);
            ellipse(this.centerX + this.size / 3, this.centerY + this.size / 3,
                this.dotSize, this.dotSize);
            ellipse(this.centerX + this.size / 3, this.centerY - this.size / 3,
                this.dotSize, this.dotSize);
            break;
        case 5:
            ellipse(this.centerX - this.size / 3, this.centerY + this.size / 3,
                this.dotSize, this.dotSize);
            ellipse(this.centerX - this.size / 3, this.centerY - this.size / 3,
                this.dotSize, this.dotSize);
            ellipse(this.centerX, this.centerY,
                this.dotSize, this.dotSize);
            ellipse(this.centerX + this.size / 3, this.centerY + this.size / 3,
                this.dotSize, this.dotSize);
            ellipse(this.centerX + this.size / 3, this.centerY - this.size / 3,
                this.dotSize, this.dotSize);
            break;
        case 6:
            ellipse(this.centerX - this.size / 3, this.centerY + this.size / 3,
                this.dotSize, this.dotSize);
            ellipse(this.centerX - this.size / 3, this.centerY - this.size / 3,
                this.dotSize, this.dotSize);
            ellipse(this.centerX - this.size / 3, this.centerY,
                this.dotSize, this.dotSize);
            ellipse(this.centerX + this.size / 3, this.centerY + this.size / 3,
                this.dotSize, this.dotSize);
            ellipse(this.centerX + this.size / 3, this.centerY - this.size / 3,
                this.dotSize, this.dotSize);
            ellipse(this.centerX + this.size / 3, this.centerY,
                this.dotSize, this.dotSize);
            break;

    }

    this.showExercise();
};

/*
 *  roll - randomly set the face value
 */
Die.prototype.roll = function () {
    if (this.rollMode) {

        if (!this.keep) {
            this.faceValue = floor(random(0, 6)) + 1;
        }
    }
    return this.faceValue;
};


/*
 *  roll - randomly set the face value
 */
Die.prototype.stopRolling = function () {
    this.rollMode = false;
};

/*
 *  getFaceValue 
 */
Die.prototype.getFaceValue = function () {
    return this.faceValue;
};

Die.prototype.reset = function () {
    this.rollMode = true;
    this.checked = false;
    this.keep = false;
}


background(0, 0, 0);

var diceRoller = new DiceRoller();

void startRoll() {
    diceRoller.resetRolling();
    rollDice();
}

void rollDice() {

    diceRoller.roll();

}


draw = function () {

    diceRoller.draw();

};

mouseClicked = function () {

    var anyClicked = false;
    for (var i = 0; i < diceRoller.dice.length; i++) {
        if (diceRoller.dice[i].isClicked()) {
            anyClicked = true;
        }
    }
    if (!anyClicked) {
        rollDice();
    }
};
